<?php
// admin/pedido_detalhes.php

// 1. Inclui o script de proteção de acesso e a conexão com o banco
include 'verifica_admin.php'; 
include '../conexao.php'; 

// Variável para mensagens de status (sucesso/erro)
$mensagem = $_SESSION['mensagem'] ?? '';
unset($_SESSION['mensagem']); 

// Variáveis para armazenar os dados
$pedido = null;
$itens_pedido = [];

// =============================================================================
// PARTE 1: VALIDAÇÃO DO ID E BUSCA DOS DADOS DO PEDIDO
// =============================================================================

$id_pedido = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id_pedido) {
    $_SESSION['mensagem'] = "ID do pedido não especificado ou inválido.";
    header('Location: controle_pedidos.php');
    exit;
}

// 1.1. Buscar Dados Principais do Pedido e Cliente
$sql_pedido = "
    SELECT 
        p.*, 
        u.nome AS nome_cliente,
        u.email AS email_cliente,
        u.telefone, u.cep, u.endereco, u.bairro, u.cidade, u.uf, u.numero
    FROM 
        pedidos p
    INNER JOIN 
        usuarios u ON p.usuario_id = u.id
    WHERE 
        p.id = ?
";

$stmt_pedido = $conn->prepare($sql_pedido);
if (!$stmt_pedido) {
    die("Erro na preparação da consulta de pedido: " . $conn->error);
}

$stmt_pedido->bind_param("i", $id_pedido);
$stmt_pedido->execute();
$resultado_pedido = $stmt_pedido->get_result();

if ($resultado_pedido->num_rows === 0) {
    $_SESSION['mensagem'] = "Pedido #{$id_pedido} não encontrado.";
    header('Location: controle_pedidos.php');
    exit;
}

$pedido = $resultado_pedido->fetch_assoc();
$stmt_pedido->close();

// 1.2. Buscar Itens do Pedido
$sql_itens = "
    SELECT 
        ip.quantidade, 
        ip.preco_unitario, 
        prod.nome AS nome_produto,
        prod.imagem AS imagem_produto
    FROM 
        itens_pedido ip
    INNER JOIN 
        produtos prod ON ip.produto_id = prod.id
    WHERE 
        ip.pedido_id = ?
";

$stmt_itens = $conn->prepare($sql_itens);
if (!$stmt_itens) {
    die("Erro na preparação da consulta de itens: " . $conn->error);
}

$stmt_itens->bind_param("i", $id_pedido);
$stmt_itens->execute();
$resultado_itens = $stmt_itens->get_result();
while ($item = $resultado_itens->fetch_assoc()) {
    $itens_pedido[] = $item;
}
$stmt_itens->close();


// =============================================================================
// PARTE 2: PROCESSAR ATUALIZAÇÃO DE STATUS (POST)
// =============================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['novo_status'])) {
    
    $novo_status = trim($_POST['novo_status']);
    
    // Lista de status válidos para evitar SQL Injection
    $status_validos = ['Processando', 'Enviado', 'Concluido', 'Cancelado'];
    
    if (in_array($novo_status, $status_validos)) {
        
        $sql_update = "UPDATE pedidos SET status = ? WHERE id = ?";
        $stmt_update = $conn->prepare($sql_update);
        
        if ($stmt_update) {
            $stmt_update->bind_param("si", $novo_status, $id_pedido);
            
            if ($stmt_update->execute()) {
                // Atualiza a variável $pedido para refletir a mudança imediata
                $pedido['status'] = $novo_status; 
                $_SESSION['mensagem'] = "Status do Pedido #{$id_pedido} atualizado para **{$novo_status}** com sucesso!";
            } else {
                $_SESSION['mensagem'] = "Erro ao atualizar o status: " . $stmt_update->error;
            }
            $stmt_update->close();
        } else {
            $_SESSION['mensagem'] = "Erro na preparação da atualização: " . $conn->error;
        }
    } else {
        $_SESSION['mensagem'] = "Status inválido fornecido.";
    }

    // Recarrega a página para exibir a mensagem e evitar re-envio do formulário
    header("Location: pedido_detalhes.php?id={$id_pedido}");
    exit;
}

// Fecha a conexão após todas as operações
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Detalhes do Pedido #<?php echo htmlspecialchars($id_pedido); ?></title>
    <link rel="stylesheet" href="../../css/dashbord.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .detalhes-container { display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px; }
        .info-box { flex: 1; min-width: 300px; padding: 20px; border: 1px solid #ddd; border-radius: 8px; background-color: #f9f9f9; }
        .info-box h3 { border-bottom: 2px solid #ccc; padding-bottom: 10px; margin-top: 0; color: #007bff; }
        .info-box p { margin: 5px 0; }
        .items-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .items-table th, .items-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .items-table th { background-color: #007bff; color: white; }
        .product-img-mini { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; vertical-align: middle; margin-right: 10px; }
        .status-form { display: flex; align-items: center; gap: 10px; margin-top: 20px; padding: 15px; background-color: #e9ecef; border-radius: 5px; }
        .status-form label { font-weight: bold; }
        .status-form select { padding: 8px; border-radius: 4px; border: 1px solid #ccc; }
        .status-form button { padding: 8px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .status-form button:hover { background-color: #1e7e34; }
        .status-atual { font-size: 1.2em; font-weight: bold; padding: 5px 10px; border-radius: 4px; display: inline-block; margin-left: 10px; }
        .status-processando { background-color: #ffc107; color: #343a40; }
        .status-enviado { background-color: #17a2b8; color: white; }
        .status-concluido { background-color: #28a745; color: white; }
        .status-cancelado { background-color: #dc3545; color: white; }
    </style>
</head>
<body>
    
    <header>
        <h1>Painel Administrativo | Detalhes do Pedido #<?php echo htmlspecialchars($id_pedido); ?></h1>
    </header>

    <nav>
        <a href="dashboard.php">Dashboard</a> | 
        <a href="controle_pedidos.php">Voltar para Pedidos</a> | 
        <a href="../php/logout.php" class="logout-btn">Sair</a>
    </nav>

    <main class="container">
        
        <?php if ($mensagem): ?>
            <div style="padding: 10px; margin-bottom: 15px; border: 1px solid; background-color: <?php echo strpos($mensagem, 'sucesso') !== false ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo strpos($mensagem, 'sucesso') !== false ? '#155724' : '#721c24'; ?>;">
                <?php echo $mensagem; ?>
            </div>
        <?php endif; ?>
        
        <h2>Detalhes do Pedido</h2>

        <div class="detalhes-container">
            <div class="info-box">
                <h3>Informações Gerais</h3>
                <p><strong>ID do Pedido:</strong> #<?php echo htmlspecialchars($pedido['id']); ?></p>
                <p><strong>Data/Hora:</strong> <?php echo date('d/m/Y H:i:s', strtotime($pedido['data_pedido'])); ?></p>
                <p><strong>Valor Total:</strong> R$ <?php echo number_format($pedido['valor_total'], 2, ',', '.'); ?></p>
                <p><strong>Status Atual:</strong> 
                    <span class="status-atual status-<?php echo strtolower(str_replace(' ', '', $pedido['status'])); ?>">
                        <?php echo htmlspecialchars($pedido['status']); ?>
                    </span>
                </p>
            </div>
            
            <div class="info-box">
                <h3>Cliente e Entrega</h3>
                <p><strong>Nome:</strong> <?php echo htmlspecialchars($pedido['nome_cliente']); ?></p>
                <p><strong>E-mail:</strong> <?php echo htmlspecialchars($pedido['email_cliente']); ?></p>
                <p><strong>Telefone:</strong> <?php echo htmlspecialchars($pedido['telefone']); ?></p>
                <hr>
                <p><strong>Endereço:</strong> <?php echo htmlspecialchars($pedido['endereco']) . ", " . htmlspecialchars($pedido['numero']); ?></p>
                <p><strong>Bairro:</strong> <?php echo htmlspecialchars($pedido['bairro']); ?></p>
                <p><strong>Cidade/UF:</strong> <?php echo htmlspecialchars($pedido['cidade']) . "/" . htmlspecialchars($pedido['uf']); ?></p>
                <p><strong>CEP:</strong> <?php echo htmlspecialchars($pedido['cep']); ?></p>
            </div>
        </div>
        
        <div class="status-form">
            <form action="pedido_detalhes.php?id=<?php echo $id_pedido; ?>" method="POST">
                <label for="novo_status">Alterar Status:</label>
                <select name="novo_status" id="novo_status" required>
                    <option value="Processando" <?php if ($pedido['status'] == 'Processando') echo 'selected'; ?>>Processando</option>
                    <option value="Enviado" <?php if ($pedido['status'] == 'Enviado') echo 'selected'; ?>>Enviado</option>
                    <option value="Concluido" <?php if ($pedido['status'] == 'Concluido') echo 'selected'; ?>>Concluído</option>
                    <option value="Cancelado" <?php if ($pedido['status'] == 'Cancelado') echo 'selected'; ?>>Cancelado</option>
                </select>
                <button type="submit">Atualizar Status</button>
            </form>
        </div>
        
        
        <h3>Itens Comprados (<?php echo count($itens_pedido); ?>)</h3>

        <?php if (!empty($itens_pedido)): ?>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Preço Unitário</th>
                        <th>Quantidade</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_itens = 0;
                    foreach ($itens_pedido as $item): 
                        $subtotal = $item['preco_unitario'] * $item['quantidade'];
                        $total_itens += $subtotal;
                    ?>
                    <tr>
                        <td>
                            <img src="../../<?php echo htmlspecialchars($item['imagem_produto']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['nome_produto']); ?>" class="product-img-mini">
                            <?php echo htmlspecialchars($item['nome_produto']); ?>
                        </td>
                        <td>R$ <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars($item['quantidade']); ?></td>
                        <td>R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                        <td colspan="3" style="text-align: right; font-weight: bold;">Total dos Itens:</td>
                        <td style="font-weight: bold;">R$ <?php echo number_format($total_itens, 2, ',', '.'); ?></td>
                    </tr>
                </tbody>
            </table>
            
            <p style="margin-top: 20px;">
                <small>**NOTA:** O valor total do pedido na tabela principal (R$ <?php echo number_format($pedido['valor_total'], 2, ',', '.'); ?>) deve ser igual ou superior ao **Total dos Itens** (R$ <?php echo number_format($total_itens, 2, ',', '.'); ?>) caso você adicione taxas de envio/frete no `checkout.php`.</small>
            </p>
        <?php else: ?>
            <p>Nenhum item encontrado para este pedido.</p>
        <?php endif; ?>

    </main>

    <script src="../../java script/darkmode.js"></script>
</body>
</html>