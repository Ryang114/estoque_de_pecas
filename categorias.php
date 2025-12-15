<?php
session_start();
require 'conexao.php'; // Inclui a conexão com o banco

// -----------------------------------------------------------------
// Configuração da Consulta: Lista todos os produtos
// -----------------------------------------------------------------
$sql = "SELECT id, nome, preco, imagem, categoria FROM produtos ORDER BY nome ASC";
$resultado = $conn->query($sql);

// Verifica se a consulta foi bem-sucedida
if (!$resultado) {
    die("Erro ao listar produtos: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todas as Categorias - A-Z Vendas</title>
    <link rel="stylesheet" href="../css/produtos.css">
    <link rel="stylesheet" href="../css/categorias.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
    
    <style>
        .add-to-cart-link {
            display: block;
            background-color: #007bff; /* Cor do botão */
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
        <a href="../php/produtos.php">Produtos</a> | 
        <a href="../php/contato.php">Contato</a>
    </nav>
    
    <main class="container"> 
    
    <h2 class="category-title">🛒 Todos os Produtos</h2>
    <p class="category-description">Confira a nossa seleção completa de produtos e encontre o que você precisa!</p>

<div class="products-grid">

    <?php 
    // LOOP DINÂMICO DE PRODUTOS
    if ($resultado->num_rows > 0) { // Início do IF
        while($produto = $resultado->fetch_assoc()) { // Início do WHILE
            $id_produto = htmlspecialchars($produto['id']);
            $nome_produto = htmlspecialchars($produto['nome']);
            $preco_produto = number_format($produto['preco'], 2, ',', '.'); // Formata o preço
            
            // ----------------------------------------------------------------
            // CÓDIGO DE CORREÇÃO DO CAMINHO DA IMAGEM
            // ----------------------------------------------------------------
            $imagem_db = htmlspecialchars($produto['imagem']);
            
            // Se o valor do DB JÁ tiver o prefixo 'imagens/', remove a duplicação
            if (str_starts_with($imagem_db, 'imagens/')) {
                $imagem_db = substr($imagem_db, strlen('imagens/'));
            }
            
            // Monta o caminho final: Sobe um nível (../), acessa 'imagens/', e adiciona o nome limpo.
            $imagem_produto = '../imagens/' . $imagem_db; 
            // ----------------------------------------------------------------
        ?>
        
        <div class="product-card" data-category="<?php echo htmlspecialchars($produto['categoria']); ?>">
            
            <a href="./detalhes_produto.php?id=<?php echo $id_produto; ?>" title="Ver detalhes de <?php echo $nome_produto; ?>">
                <img src="<?php echo $imagem_produto; ?>" alt="<?php echo $nome_produto; ?>" class="product-image">
                <h3 class="product-title"><?php echo $nome_produto; ?></h3>
            </a>
            
            <p class="product-price">R$ <?php echo $preco_produto; ?></p>
            
            <a href="./adicionar_carrinho.php?id=<?php echo $id_produto; ?>" class="add-to-cart-link">Comprar</a>
        </div>
        
        <?php 
        } // Fim do WHILE
    } else { // Início do ELSE (se não houver produtos)
    ?>
        <p>Nenhum produto encontrado nesta categoria.</p>
    <?php 
    } // Fim do IF
    ?>

</div>

<?php 
// Fecha a conexão com o banco de dados
$conn->close(); 
?>
    </main>
     
    <footer>
        <p>&copy;A-Z Vendas. Todos os direitos reservados.</p>
    </footer>
    
    <script src="../java script/darkmode.js"></script>
</body>
</html>