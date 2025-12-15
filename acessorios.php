<?php
session_start();

// -------------------------------------------------------------\r\n
// NOVO CÓDIGO: CAPTURA E LIMPEZA DAS MENSAGENS DE SESSÃO
$mensagem_sucesso = $_SESSION['sucesso'] ?? '';
$mensagem_erro = $_SESSION['erro'] ?? '';
unset($_SESSION['sucesso']);
unset($_SESSION['erro']);
// -------------------------------------------------------------\r\n

// BLOCO DE SEGURANÇA (MANTIDO DO SEU CÓDIGO ORIGINAL - OPÇÃO DE REDIRECIONAR QUANDO DESLOGADO)
// Nota: Se você descomentar o bloco abaixo, os usuários deslogados serão forçados a fazer login.
/*
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    $_SESSION['aviso_login'] = "Você precisa estar logado para ver os acessórios e periféricos.";
    $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI']; 
    header('Location: login.php'); 
    exit;
}
*/
// FIM DO BLOCO DE SEGURANÇA

require 'conexao.php'; 

// CÓDIGO DE BUSCA: Busca todos os produtos onde categoria é 'acessorios'
$sql = "SELECT id, nome, preco, imagem, categoria FROM produtos WHERE categoria = 'acessorios' ORDER BY nome ASC";
$resultado = $conn->query($sql);

if (!$resultado) {
    die("Erro ao listar acessórios: " . $conn->error);
}
// -------------------------------------------------------------\r\n
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acessórios e Periféricos - A-Z Vendas</title>
    <link rel="stylesheet" href="../css/produtos.css">
    <link rel="stylesheet" href="../css/categorias.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
    
    <style>
        .add-to-cart-link {
            display: block;
            background-color: #007bff;
            color: white;
            text-align: center;
            padding: 10px 15px;
            margin-top: 10px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        .add-to-cart-link:hover {
            background-color: #0056b3;
        }
        /* ESTILOS PARA NOTIFICAÇÃO (ADICIONADOS) */
        .notification-message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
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
    
    <h2 class="category-title">🎧 Acessórios e Periféricos</h2>
    <p class="category-description">Tudo o que você precisa para complementar seus dispositivos: mouses, teclados, fones e mais.</p>
    
    <?php if (!empty($mensagem_sucesso)): ?>
        <div class="notification-message success"><?php echo $mensagem_sucesso; ?></div>
    <?php endif; ?>
    
    <?php if (!empty($mensagem_erro)): ?>
        <div class="notification-message error"><?php echo $mensagem_erro; ?></div>
    <?php endif; ?>
    <div class="products-grid">
        
        <?php 
        // LOOP DINÂMICO DE PRODUTOS
        if ($resultado->num_rows > 0): 
            while($produto = $resultado->fetch_assoc()): 
                $id_produto = htmlspecialchars($produto['id']);
                $nome_produto = htmlspecialchars($produto['nome']);
                $preco_produto = number_format($produto['preco'], 2, ',', '.');
                $imagem_produto = '../' . htmlspecialchars($produto['imagem']); 
            ?>
            
            <div class="product-card">
                
                <a href="./detalhes_produto.php?id=<?php echo $id_produto; ?>" title="Ver detalhes de <?php echo $nome_produto; ?>">
                    <img src="<?php echo $imagem_produto; ?>" alt="<?php echo $nome_produto; ?>" class="product-image">
                    <h3 class="product-title"><?php echo $nome_produto; ?></h3>
                </a>
                
                <p class="product-price">R$ <?php echo $preco_produto; ?></p>
                
                <a href="./adicionar_carrinho.php?id=<?php echo $id_produto; ?>" class="add-to-cart-link">Comprar</a>
            </div>
            
            <?php 
            endwhile; 
        else: 
        ?>
            <p>Nenhum produto da categoria Acessórios encontrado no banco de dados.</p>
        <?php endif; ?>

    </div>
    
    <?php $conn->close(); ?>
    </main>
    
    <footer>
        <p>&copy;A-Z Vendas. Todos os direitos reservados.</p>
    </footer>
    
    <script src="../java script/darkmode.js"></script>
</body>
</html>