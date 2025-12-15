<?php
// admin/dashboard.php

// Incluir o script de proteção no topo
include 'verifica_admin.php'; 

// O restante do PHP para a página (opcional, como incluir a conexão)
include '../conexao.php'; 

// =============================================================================
// PARTE ESTATÍSTICAS PARA O GRÁFICO (Top 5 Produtos Vendidos)
// =============================================================================

$sql_grafico = "
    SELECT 
        pr.nome AS nome_produto, 
        SUM(i.quantidade) AS total_vendido
    FROM itens_pedido i
    JOIN produtos pr ON i.produto_id = pr.id
    GROUP BY pr.nome
    ORDER BY total_vendido DESC
    LIMIT 5
";

$resultado_grafico = $conn->query($sql_grafico);

$labels = []; // Nomes dos produtos
$data = [];   // Quantidades vendidas

if ($resultado_grafico) {
    while ($row = $resultado_grafico->fetch_assoc()) {
        $labels[] = $row['nome_produto'];
        $data[] = $row['total_vendido'];
    }
}
// Converte os dados para JSON para uso no JavaScript
$data_json = json_encode($data);
$labels_json = json_encode($labels);

// Fecha a conexão após buscar os dados
$conn->close(); 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>Dashboard | Admin A-Z Vendas</title>
    
    <link rel="stylesheet" href="../../css/produtos.css"> 
    <link rel="stylesheet" href="../../css/dashbord.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    
</head>
<body>
    
    <header>
        <div class="header-buttons">
            <button id="theme-toggle" class="theme-button" aria-label="Alternar Tema">
                <i class="fas fa-sun"></i> 
                <span>Modo Claro</span>
            </button>
        </div>
        
        <h1>Painel Administrativo | Bem-vindo, <?php echo htmlspecialchars($_SESSION['nome_usuario']); ?>!</h1>
    </header>

    <nav>
        <a href="dashboard.php">Dashboard</a> | 
        <a href="produtos_cadastro.php">Gerenciar Produtos</a> |
        <a href="controle_usuarios.php">Gerenciar Usuários</a> |
        <a href="controle_pedidos.php">Ver Registros de Compras</a> |
        <a href="../logout.php" class="logout-btn">Sair</a>
    </nav>

    <main class="container">
        
        <h2>Estatísticas Rápidas</h2>
        <p>Aqui você pode ver um resumo das atividades da loja.</p>

        <section class="admin-links">
            <h3>Ações Rápidas:</h3>
            <ul>
                <li><a href="produtos_cadastro.php">Adicionar novo produto</a></li>
                <li><a href="controle_usuarios.php">Ver e editar clientes</a></li>
                <li><a href="controle_pedidos.php">Processar pedidos pendentes</a></li>
                <li><a href="relatorio_produtos_vendidos.php" class="btn-relatorio">Gerar Relatório Completo (PDF)</a></li>
            </ul>
        </section>
        
        <section class="chart-container" style="margin-top: 40px; max-width: 800px; margin-left: auto; margin-right: auto;">
            <h3>Visão Geral de Vendas</h3>
            <canvas id="vendasChart"></canvas>
        </section>
        
    </main>
    
    <footer>
        <p>&copy; A-Z Vendas Admin.</p>
    </footer>

    <script>
        const dataLabels = <?php echo $labels_json; ?>;
        const dataValues = <?php echo $data_json; ?>;
        const ctx = document.getElementById('vendasChart').getContext('2d');

        if (dataLabels.length > 0) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: dataLabels,
                    datasets: [{
                        label: 'Total de Unidades Vendidas',
                        data: dataValues,
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.5)', 
                            'rgba(54, 162, 235, 0.5)', 
                            'rgba(255, 206, 86, 0.5)', 
                            'rgba(75, 192, 192, 0.5)', 
                            'rgba(153, 102, 255, 0.5)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)', 
                            'rgba(54, 162, 235, 1)', 
                            'rgba(255, 206, 86, 1)', 
                            'rgba(75, 192, 192, 1)', 
                            'rgba(153, 102, 255, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    // Garante que o gráfico se ajuste ao container em telas menores
                    maintainAspectRatio: false, 
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Total de Vendas (Unidades)'
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: true,
                            text: 'Top 5 Produtos Mais Vendidos'
                        }
                    }
                }
            });
        } else {
            // Caso não haja dados de vendas
            ctx.canvas.parentNode.innerHTML = '<p style="text-align: center; color: #888;">Nenhum produto vendido ainda para gerar o gráfico.</p>';
        }
    </script>
    
    <script src="../../java script/darkmode.js"></script>
</body>
</html>