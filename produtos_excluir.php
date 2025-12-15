<?php
// admin/produtos_excluir.php

// 1. Inclusão de Segurança e Conexão
include 'verifica_admin.php'; 
include '../conexao.php';    
// ... (código existente)

$id_produto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id_produto) {
    
    // Inicia uma transação para garantir que ambas as exclusões ocorram ou nenhuma ocorra
    $conn->begin_transaction();

    try {
        // PASSO 1: EXCLUIR OS ITENS DE PEDIDO RELACIONADOS
        $sql_excluir_itens = "DELETE FROM itens_pedido WHERE produto_id = ?";
        $stmt_itens = $conn->prepare($sql_excluir_itens);
        $stmt_itens->bind_param("i", $id_produto);
        $stmt_itens->execute();
        $stmt_itens->close();


        // PASSO 2: EXCLUIR O PRODUTO PRINCIPAL
        $sql_excluir_produto = "DELETE FROM produtos WHERE id = ?";
        $stmt_produto = $conn->prepare($sql_excluir_produto);
        $stmt_produto->bind_param("i", $id_produto);
        
        // Esta é a linha que estava falhando (linha 20)
        if ($stmt_produto->execute()) {
            
            // Se tudo deu certo, confirma a transação
            $conn->commit();
            $_SESSION['sucesso'] = "Produto ID {$id_produto} e seus registros de venda foram excluídos com sucesso!";
            
        } else {
             // Se falhar, reverte
            $conn->rollback(); 
            $_SESSION['erro'] = "Erro ao excluir produto principal: " . $stmt_produto->error;
        }
        
        $stmt_produto->close();

    } catch (Exception $e) {
        // Se ocorrer qualquer erro, reverte
        $conn->rollback();
        $_SESSION['erro'] = "Erro fatal na exclusão: " . $e->getMessage();
    }
    
} else {
    // Caso o ID não tenha sido passado
    $_SESSION['erro'] = "ID do produto não especificado para exclusão.";
}

// Fecha a conexão e redireciona
$conn->close();
header('Location: produtos_cadastro.php');
exit;
?>