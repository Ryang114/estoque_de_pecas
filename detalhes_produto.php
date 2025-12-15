<?php
session_start();
require 'conexao.php'; // Inclui a conexão com o banco

// -------------------------------------------------------------\r\n
// 1. LÓGICA DE MENSAGENS E ID DO PRODUTO
// Captura e limpa as mensagens de sessão (sucesso/erro)
$mensagem_sucesso = $_SESSION['sucesso'] ?? '';
$mensagem_erro = $_SESSION['erro'] ?? '';
unset($_SESSION['sucesso']);
unset($_SESSION['erro']);

// -------------------------------------------------------------\r\n
// 2. BUSCA DO PRODUTO (PEGA O ID DA URL)
$id_produto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Verifica se o ID é válido
if (!$id_produto) {
    $_SESSION['erro'] = "ID de produto não especificado ou inválido.";
    header('Location: produtos.php');
    exit;
}

// Prepara a consulta para buscar os detalhes do produto pelo ID
// Assumindo que a tabela 'produtos' tem as colunas: id, nome, preco, imagem, descricao, categoria
$sql = "SELECT id, nome, preco, imagem, descricao, categoria FROM produtos WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro na preparação da consulta: " . $conn->error);
}

$stmt->bind_param("i", $id_produto);
$stmt->execute();
$resultado = $stmt->get_result();
$produto = $resultado->fetch_assoc();

$stmt->close();
$conn->close();

// 3. Validação do Produto Encontrado
if (!$produto) {
    $_SESSION['erro'] = "O produto com ID #{$id_produto} não foi encontrado no estoque.";
    header('Location: produtos.php');
    exit;
}

// Variáveis para facilitar o uso no HTML
$nome_produto = htmlspecialchars($produto['nome']);
$preco_produto = number_format($produto['preco'], 2, ',', '.');
$imagem_produto = '../' . htmlspecialchars($produto['imagem']); // Ajusta o caminho da imagem
$descricao_produto = htmlspecialchars($produto['descricao']);
// -------------------------------------------------------------\r\n
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes: <?php echo $nome_produto; ?> - A-Z Vendas</title>
    <link rel="stylesheet" href="../css/produtos.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
    
    <style>
        /* CSS ESPECÍFICO PARA DETALHES */
        .product-detail-container {
            display: flex;
            gap: 40px;
            padding: 40px;
            margin: 20px auto;
            max-width: 1200px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .detail-image {
            flex: 1;
            max-width: 450px;
            text-align: center;
        }
        .detail-image img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .detail-info {
            flex: 2;
        }
        .detail-info h2 {
            font-size: 2.5em;
            color: #333;
            margin-top: 0;
        }
        .detail-price {
            font-size: 2em;
            color: #007bff;
            font-weight: bold;
            margin: 15px 0 30px;
        }
        .detail-description {
            font-size: 1.1em;
            line-height: 1.6;
            color: #555;
            margin-bottom: 30px;
        }
        .add-to-cart-link {
            display: inline-block;
            background-color: #28a745; /* Cor de sucesso para o botão Comprar */
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 50px;
            font-size: 1.2em;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.1s;
        }
        .add-to-cart-link:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        /* ESTILOS PARA NOTIFICAÇÃO (MENSAGENS) */
        .notification-message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
            max-width: 1200px;
            margin: 20px auto;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        /* Responsividade básica */
        @media (max-width: 768px) {
            .product-detail-container {
                flex-direction: column;
                padding: 20px;
            }
            .detail-image {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    
    <header>
    <div class="header-buttons">
        <button id="theme-toggle" class="theme-button" aria-label="Alternar Tema">
            <i class="fas fa-sun"></i> 
            <span>Modo Claro</span>
        </button>

        <?php if (isset($_SESSION['logado']) && $_SESSION['logado'] === true): ?>
            <div class="user-logged-in" title="Usuário Logado">
                <i class="fas fa-user-circle"></i> 
                <span><?php echo htmlspecialchars($_SESSION['nome_usuario'] ?? "Usuário"); ?></span> 
                <a href="./logout.php" class="logout-link" title="Sair da Conta">(Sair)</a>
            </div>
        <?php else: ?>
            <a href="./login.php" class="login-icon" title="Acessar Conta">
                <i class="fas fa-user-circle"></i> 
                <span>Acessar Conta</span> 
            </a>
        <?php endif; ?>
        
        <a href="./carrinho.php" class="cart-icon" title="Ver Carrinho">
            <i class="fas fa-shopping-cart"></i>
            <span>Carrinho</span>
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
    
    <?php if (!empty($mensagem_sucesso)): ?>
        <div class="notification-message success"><?php echo $mensagem_sucesso; ?></div>
    <?php endif; ?>
    
    <?php if (!empty($mensagem_erro)): ?>
        <div class="notification-message error"><?php echo $mensagem_erro; ?></div>
    <?php endif; ?>
    <div class="product-detail-container">
        
        <div class="detail-image">
            <img src="<?php echo $imagem_produto; ?>" alt="<?php echo $nome_produto; ?>">
        </div>
        
        <div class="detail-info">
            <h2><?php echo $nome_produto; ?></h2>
            <p class="detail-category">Categoria: <strong><?php echo htmlspecialchars($produto['categoria']); ?></strong></p>
            
            <p class="detail-price">R$ <?php echo $preco_produto; ?></p>
            
            <p class="detail-description">
                <strong>Descrição Completa:</strong>
                <?php echo nl2br($descricao_produto); // nl2br para formatar quebras de linha ?>
            </p>
            
            <a href="./adicionar_carrinho.php?id=<?php echo $id_produto; ?>" class="add-to-cart-link">
                Adicionar ao Carrinho
            </a>
            
        </div>
    </div>
    
    </main>
    
    <footer>
        <p>&copy;A-Z Vendas. Todos os direitos reservados.</p>
    </footer>
    
    <script src="../java script/darkmode.js"></script>
</body>
</html>