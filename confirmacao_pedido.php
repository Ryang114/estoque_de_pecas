<?php
session_start();

// 1. Captura a mensagem de sucesso da sessão
$mensagem_sucesso = $_SESSION['sucesso'] ?? '';

// 2. Limpa a mensagem para que ela não seja exibida novamente
unset($_SESSION['sucesso']);

// 3. Se não houver mensagem, redireciona para a página principal (segurança)
if (empty($mensagem_sucesso)) {
    header('Location: produtos.php'); 
    exit;
}

// Não é necessário incluir conexao.php, pois não há consulta ao banco.
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido Confirmado! - A-Z Vendas</title>
    <link rel="stylesheet" href="../css/produtos.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
    
    <style>
        /* Estilos específicos para a caixa de confirmação */
        .confirmation-box {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            border: 2px solid #28a745; /* Cor de sucesso */
            border-radius: 10px;
            text-align: center;
            background-color: #e9f7ef;
        }
        .confirmation-box h2 {
            color: #28a745;
            font-size: 2.5em;
            margin-bottom: 20px;
        }
        .confirmation-box p {
            font-size: 1.1em;
            margin-bottom: 20px;
        }
        .confirmation-box .actions a {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .btn-home {
            background-color: #007bff;
            color: white;
        }
        .btn-home:hover {
            background-color: #0056b3;
        }
        .btn-produtos {
            background-color: #6c757d;
            color: white;
        }
        .btn-produtos:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    
    <header>
        <div class="header-buttons">
             <a href="../index.php" class="login-icon" title="Voltar para Home">
                <i class="fas fa-home"></i> 
                <span>Home</span> 
            </a>
        </div>
        <h1>A-Z Venda e revenda de produtos</h1>
    </header>
    
    <nav class="menu">
        <a href="../index.php">Home</a> | 
        <a href="./produtos.php">Produtos</a> | 
        <a href="./contato.php">Contato</a> 
    </nav>
    
    <main class="container"> 
        
        <div class="confirmation-box">
            <i class="fas fa-check-circle" style="font-size: 60px; color: #28a745; margin-bottom: 15px;"></i>
            <h2>Pedido Finalizado!</h2>
            
            <p><?php echo $mensagem_sucesso; ?></p>
            
            <p>Agradecemos sua preferência. Volte sempre!</p>
            
            <div class="actions">
                <a href="../index.php" class="btn-home">Voltar para a Home</a>
                <a href="./categorias.php" class="btn-produtos">Ver Mais Produtos</a>
            </div>
        </div>
        
    </main>
    
    <footer>
        <p>&copy;A-Z Vendas. Todos os direitos reservados.</p>
    </footer>
    
    <script src="../java script/darkmode.js"></script>
</body>
</html>