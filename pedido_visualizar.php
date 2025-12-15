<?php
// admin/pedido_visualizar.php

// Inclui a segurança e a conexão
include 'verifica_admin.php'; 
include '../conexao.php'; 

// =============================================================================
// PARTE 1: OBTER O ID DO PEDIDO E VALIDAR
// =============================================================================
$pedido_id = $_GET['id'] ?? null;

if (!$pedido_id || !is_numeric($pedido_id) || $pedido_id <= 0) {
    $_SESSION['mensagem'] = "ID do pedido inválido.";
    header('Location: controle_pedidos.php');
    exit;
}

// =============================================================================
// PARTE 2: BUSCAR DETALHES DO PEDIDO (Gerais e Cliente)
// =============================================================================
try {
    // Consulta para buscar o pedido e os dados do cliente
    // Atenção: Usamos p.id_usuario conforme o último erro reportado.
    $sql_pedido = "
        SELECT 
            p.id, 
            p.data_pedido, 
            p.valor_total, 
            p.status, 
            u.nome AS nome_cliente,
            u.email AS email_cliente,
            u.telefone AS telefone_cliente
        FROM 
            pedidos p
        JOIN 
            usuarios u ON p.id_usuario = u.id  
        WHERE 
            p.id = ?
    ";
    
    $stmt_pedido = $conn->prepare($sql_pedido);
    $stmt_pedido->bind_param("i", $pedido_id);
    $stmt_pedido->execute();
    $resultado_pedido = $stmt_pedido->get_result();

    if ($resultado_pedido->num_rows === 0) {
        $_SESSION['mensagem'] = "Pedido com ID " . htmlspecialchars($pedido_id) . " não encontrado.";
        header('Location: controle_pedidos.php');
        exit;
    }
    
    $pedido = $resultado_pedido->fetch_assoc();
    $stmt_pedido->close();

    // =============================================================================
    // PARTE 3: BUSCAR ITENS DO PEDIDO
    // =============================================================================
    $sql_itens = "
        SELECT 
            i.quantidade, 
            i.preco_unitario,
            pr.nome AS nome_produto,
            pr.descricao
        FROM 
            itens_pedido i
        JOIN 
            produtos pr ON i.produto_id = pr.id
        WHERE 
            i.pedido_id = ?
    ";
    
    $stmt_itens = $conn->prepare($sql_itens);
    $stmt_itens->bind_param("i", $pedido_id);
    $stmt_itens->execute();
    $resultado_itens = $stmt_itens->get_result();
    
    $stmt_itens->close();
    
} catch (Exception $e) {
    $_SESSION['mensagem'] = "Erro ao buscar detalhes do pedido: " . $e->getMessage();
    header('Location: controle_pedidos.php');
    exit;
}

// Formatação da data e do valor
$data_formatada = (new DateTime($pedido['data_pedido']))->format('d/m/Y H:i:s');
$valor_formatado = number_format($pedido['valor_total'], 2, ',', '.');
$status_classe = 'status-' . strtolower(str_replace(' ', '-', $pedido['status']));

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    
    <title>Detalhes do Pedido #<?php echo htmlspecialchars($pedido_id); ?> | Admin A-Z Vendas</title>
    
    <link rel="stylesheet" href="../../style.css"> 
    <link rel="stylesheet" href="../../css/dashbord.css"> 
    <link rel="stylesheet" href="../../css/controle_admin.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        .detalhe-card {
            /* Estilos similares a usuario_visualizar.php */
            background-color: var(--cor-fundo);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            border: 1px solid var(--cor-texto-secundaria);
        }
        body.dark-mode .detalhe-card {
            box-shadow: 0 4px 8px rgba(255, 255, 255, 0.1);
            border-color: #333;
        }
        .detalhe-item {
            padding: 10px 0;
            border-bottom: 1px dashed #ccc;
        }
        .detalhe-item:last-child {
            border-bottom: none;
        }
        .detalhe-item strong {
            display: inline-block;
            min-width: 150px;
            font-weight: bold;
            color: var(--cor-primaria);
        }
        .detalhe-item .status-tag {
            font-weight: bold;
            padding: 4px 8px;
            border-radius: 4px;
        }
        .status-pendente { background-color: #ffcc00; color: #333; }
        .status-processando { background-color: #007bff; color: white; }
        .status-enviado { background-color: #28a745; color: white; }
        .status-entregue { background-color: #17a2b8; color: white; }
        .tabela-itens { margin-top: 30px; }
        .tabela-itens th, .tabela-itens td { text-align: center; }
    </style>
</head>
<body>
    <header>
        <button id="theme-toggle" class="toggle-theme-btn" aria-label="Alternar Tema">
            <i class="fas fa-sun"></i> 
            <span>Modo Claro</span>
        </button>
        
        <h1>Painel Administrativo</h1>
    </header>

    <nav class="menu">
        <a href="dashboard.php">Dashboard</a> |
        <a href="controle_usuarios.php">Usuários</a> |
        <a href="controle_pedidos.php">Pedidos</a> |
        <a href="../logout.php">Sair</a>
    </nav>

    <main class="container"> 
        <h1>Detalhes do Pedido #<?php echo htmlspecialchars($pedido['id']); ?></h1>

        <section class="detalhe-card">
            <h2>Informações do Pedido</h2>
            
            <div class="detalhe-item">
                <strong>Data do Pedido:</strong> <?php echo $data_formatada; ?>
            </div>
            
            <div class="detalhe-item">
                <strong>Valor Total:</strong> R$ <?php echo $valor_formatado; ?>
            </div>
            
            <div class="detalhe-item">
                <strong>Status Atual:</strong> 
                <span class="status-tag <?php echo $status_classe; ?>"><?php echo htmlspecialchars(ucfirst($pedido['status'])); ?></span>
            </div>
        </section>

        <section class="detalhe-card" style="margin-top: 20px;">
            <h2>Informações do Cliente</h2>
            
            <div class="detalhe-item">
                <strong>Nome do Cliente:</strong> <?php echo htmlspecialchars($pedido['nome_cliente']); ?>
            </div>
            
            <div class="detalhe-item">
                <strong>E-mail:</strong> <?php echo htmlspecialchars($pedido['email_cliente']); ?>
            </div>
            
            <div class="detalhe-item">
                <strong>Telefone:</strong> <?php echo htmlspecialchars($pedido['telefone_cliente']); ?>
            </div>
        </section>

        <section class="tabela-itens detalhe-card">
            <h2>Itens do Pedido</h2>
            <?php if ($resultado_itens->num_rows > 0): ?>
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Descrição</th>
                            <th>Qtd.</th>
                            <th>Preço Unitário</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $subtotal_geral = 0;
                        while($item = $resultado_itens->fetch_assoc()): 
                            $subtotal_item = $item['quantidade'] * $item['preco_unitario'];
                            $subtotal_geral += $subtotal_item;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['nome_produto']); ?></td>
                            <td><?php echo htmlspecialchars($item['descricao']); ?></td>
                            <td><?php echo $item['quantidade']; ?></td>
                            <td>R$ <?php echo number_format($item['preco_unitario'], 2, ',', '.'); ?></td>
                            <td>R$ <?php echo number_format($subtotal_item, 2, ',', '.'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                        
                        <tr>
                            <td colspan="4" style="text-align: right; font-weight: bold;">TOTAL PAGO:</td>
                            <td style="font-weight: bold;">R$ <?php echo number_format($pedido['valor_total'], 2, ',', '.'); ?></td>
                        </tr>
                    </tbody>
                </table>

            <?php else: ?>
                <p>Nenhum item encontrado para este pedido.</p>
            <?php endif; ?>

        </main>

    <footer>
        <p>&copy;A-Z Vendas Admin. Todos os direitos reservados.</p>
    </footer>

    <script src="../../java script/darkmode.js"></script>

    <?php 
    // Fechar a conexão com o banco de dados
    $conn->close();
    ?>
</body>
</html>