<?php
// admin/controle_pedidos.php

// Inclui a segurança e a conexão
include 'verifica_admin.php'; 
include '../conexao.php'; 

// NOVO: TRATAMENTO DE MENSAGENS DE SESSÃO
// Prepara as variáveis para exibir mensagens de sucesso/erro com as classes CSS
$mensagem = '';
$classe_status = '';

if (isset($_SESSION['sucesso'])) {
    $mensagem = $_SESSION['sucesso'];
    $classe_status = 'success';
    unset($_SESSION['sucesso']);
} elseif (isset($_SESSION['erro'])) {
    $mensagem = $_SESSION['erro'];
    $classe_status = 'error';
    unset($_SESSION['erro']);
}
// Limpa a variável antiga, se existir
unset($_SESSION['mensagem']); 

// =============================================================================
// PARTE 1: BUSCAR TODOS OS PEDIDOS
// =============================================================================

// Query para selecionar todos os pedidos, juntando com o nome do usuário/cliente
$sql_selecionar = "
    SELECT 
        p.id, 
        p.data_pedido, 
        p.valor_total, 
        u.nome AS nome_cliente,
        p.status
    FROM 
        pedidos p
    JOIN 
        usuarios u ON p.id_usuario = u.id  
    ORDER BY 
        p.data_pedido DESC
";

$resultado = $conn->query($sql_selecionar);

if (!$resultado) {
    // Adiciona uma mensagem de erro robusta em caso de falha na query
    $mensagem = "Erro ao listar pedidos: " . $conn->error;
    $classe_status = 'error';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    
    <title>Controle de Pedidos | Admin A-Z Vendas</title>
    
    <link rel="stylesheet" href="../../style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../../css/dashbord.css"> 
    <link rel="stylesheet" href="../../css/controle_admin.css"> 
    
    <style>
        /* Estilo Base para as Tags de Status */
        .status-pendente, .status-processando, .status-entregue, .status-cancelado,
        .status-aguardando-pagamento, .status-finalizado {
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: bold;
            display: inline-block; 
            font-size: 0.85em;
            min-width: 80px; 
            text-align: center;
        }

        /* Cores de Status Padrão (Light Mode) */
        .status-pendente, .status-aguardando-pagamento {
            background-color: #ffc107; /* Amarelo/Laranja claro */
            color: #333; 
        }
        .status-processando {
            background-color: #007bff; /* Azul */
            color: white; 
        }
        .status-entregue, .status-finalizado {
            background-color: #28a745; /* Verde */
            color: white; 
        }
        .status-cancelado {
            background-color: #dc3545; /* Vermelho */
            color: white; 
        }

        /* Cores de Status Dark Mode (usando o Laranja --cor-primaria) */
        /* Esta regra fará o status 'Pendente' usar o seu laranja no Dark Mode */
        body.dark-mode .status-pendente, body.dark-mode .status-aguardando-pagamento { 
            background-color: var(--cor-primaria); /* Laranja Escuro do Tema */
            color: #000; /* Texto preto para alto contraste com o Laranja */
        }
        body.dark-mode .status-processando { 
            background-color: #004a99; /* Azul Escuro */
            color: #fff; 
        }
        body.dark-mode .status-entregue, body.dark-mode .status-finalizado { 
            background-color: #1a5c29; /* Verde Escuro */
            color: #fff; 
        }
        body.dark-mode .status-cancelado { 
            background-color: #8c2630; /* Vermelho Escuro */
            color: #fff; 
        }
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
        <h1>Controle de Pedidos</h1>
        
        <?php if ($mensagem): ?>
            <div class="notification-message <?php echo $classe_status; ?>">
                <?php echo htmlspecialchars($mensagem); ?>
            </div>
        <?php endif; ?>

        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <div class="dashboard-content"> 
                
                <div class="table-responsive"> 
                    <table class="order-table"> <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Data</th>
                                <th>Valor Total</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($pedido = $resultado->fetch_assoc()): 
                                // Formatação de data e valor
                                $data_formatada = (new DateTime($pedido['data_pedido']))->format('d/m/Y H:i');
                                $valor_formatado = number_format($pedido['valor_total'], 2, ',', '.');
                                
                                // Define classe para o status (converte para minúsculo e tira espaços)
                                $status_classe = 'status-' . strtolower(str_replace(' ', '-', $pedido['status']));
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($pedido['id']); ?></td>
                                <td><?php echo htmlspecialchars($pedido['nome_cliente']); ?></td>
                                <td><?php echo $data_formatada; ?></td>
                                <td>R$ <?php echo $valor_formatado; ?></td>
                                <td><span class="<?php echo $status_classe; ?>"><?php echo htmlspecialchars(ucfirst($pedido['status'])); ?></span></td>
                                <td>
                                    <a href="pedido_visualizar.php?id=<?php echo $pedido['id']; ?>" class="acao visualizar" title="Ver Produtos Comprados">
                                        <i class="fas fa-eye"></i> Detalhes
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div> 
        <?php else: ?>
            <p>Nenhum pedido registrado no momento.</p>
        <?php endif; ?>

    </main>

    <footer>
        <p>&copy; A-Z Vendas Admin. Todos os direitos reservados.</p>
    </footer>

    <script src="../../java script/darkmode.js"></script>
    <?php
    // Fechar a conexão com o banco de dados
    $conn->close();
    ?>
</body>
</html>