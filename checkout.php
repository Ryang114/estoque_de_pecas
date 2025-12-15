<?php
session_start();
require 'conexao.php'; 

// ------------------------------------------------------------
// 1. VERIFICAÇÃO DE PRÉ-REQUISITOS E ID DO USUÁRIO
// ------------------------------------------------------------

// 🎯 CORREÇÃO: Busca explicitamente 'id_usuario' para corresponder ao processa_login.php
$id_usuario = $_SESSION['id_usuario'] ?? null; 
$nome_usuario = $_SESSION['nome_usuario'] ?? 'Cliente';

// Verificação Crítica: ID Válido
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || !$id_usuario || !is_numeric($id_usuario) || $id_usuario <= 0) {
    
    // Esta é a mensagem que você estava recebendo
    $_SESSION['erro'] = "Sessão de usuário inválida. Faça login novamente para finalizar a compra.";
    
    // Salva o destino para voltar aqui após o login
    $_SESSION['redirect_to'] = 'checkout.php'; 
    
    header('Location: login.php'); 
    exit;
}

// Verifica se o carrinho tem itens
if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
    $_SESSION['erro'] = "Seu carrinho está vazio. Adicione produtos antes de finalizar.";
    header('Location: carrinho.php'); 
    exit;
}

// ------------------------------------------------------------
// 2. CÁLCULO FINAL
// ------------------------------------------------------------
$carrinho_itens = $_SESSION['carrinho'];
$total_pedido = 0;
foreach ($carrinho_itens as $item) {
    // Certifica-se de que preço é float e quantidade é int na multiplicação
    $total_pedido += (float)$item['preco'] * (int)$item['quantidade'];
}

// ------------------------------------------------------------
// 3. PROCESSAMENTO DO PEDIDO (TRANSAÇÃO)
// ------------------------------------------------------------

try {
    $conn->begin_transaction();

    // 3.1. INSERÇÃO NA TABELA 'pedidos'
    // Usa 'id_usuario' (correto para a sua tabela e FK)
    $sql_pedido = "INSERT INTO pedidos (id_usuario, data_pedido, valor_total) 
                   VALUES (?, NOW(), ?)";
    
    $stmt_pedido = $conn->prepare($sql_pedido);

    if (!$stmt_pedido) {
        throw new Exception("Erro na preparação do pedido: " . $conn->error);
    }
    
    // Tipagem: 'id' (integer, double/decimal)
    $stmt_pedido->bind_param("id", $id_usuario, $total_pedido); 
    $stmt_pedido->execute();

    $pedido_id = $conn->insert_id;
    $stmt_pedido->close();

    // 3.2. INSERÇÃO NA TABELA 'itens_pedido'
    $sql_item = "INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario) 
                 VALUES (?, ?, ?, ?)";
    $stmt_item = $conn->prepare($sql_item);

    if (!$stmt_item) {
        throw new Exception("Erro na preparação dos itens: " . $conn->error);
    }
    
    foreach ($carrinho_itens as $item) {
        $produto_id = $item['id'];
        $quantidade = $item['quantidade'];
        $preco_unitario = $item['preco'];
        
        // Tipagem: 'iiid' (integer, integer, integer, double/decimal)
        $stmt_item->bind_param("iiid", $pedido_id, $produto_id, $quantidade, $preco_unitario); 
        $stmt_item->execute();
    }
    
    $stmt_item->close();

    // 3.3. COMMIT
    $conn->commit();
    $conn->close();

    // ------------------------------------------------------------
    // 4. FINALIZAÇÃO
    // ------------------------------------------------------------

    unset($_SESSION['carrinho']);
    
    $mensagem_final = "Parabéns, **{$nome_usuario}**! Seu pedido (Nº **{$pedido_id}**) no valor de R$ " . 
                      number_format($total_pedido, 2, ',', '.') . 
                      " foi realizado com sucesso.";
                      
    $_SESSION['sucesso'] = $mensagem_final;
    
    header('Location: confirmacao_pedido.php'); 
    exit;

} catch (Exception $e) {
    // 3.4. ROLLBACK
    $conn->rollback();
    
    $_SESSION['erro'] = "Falha ao finalizar o pedido. Detalhe: " . $e->getMessage();
    
    header('Location: carrinho.php');
    exit;
}
?>