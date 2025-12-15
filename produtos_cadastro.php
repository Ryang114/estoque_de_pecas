<?php
// O 'verifica_admin.php' já inicia a session_start() de forma segura
include 'verifica_admin.php'; 
include '../conexao.php'; // O conexao.php está na pasta php/

// Variável para mensagens de status (sucesso ou erro)
$mensagem_status = '';
$classe_status = '';

// ==============================================================================
// PARTE 1: Processar o Cadastro (CREATE) 
// ==============================================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['cadastrar'])) {
    
    $nome = $_POST['nome'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    
    // Converte vírgula para ponto para inserção no banco
    $preco_bruto = str_replace(',', '.', $_POST['preco'] ?? '0.00'); 
    $preco = (float) $preco_bruto;

    // Assumimos que o campo 'imagem' contém o caminho 'imagens/nome.jpg'
    $imagem = $_POST['imagem'] ?? 'imagens/placeholder.jpg'; 

    $sql_inserir = "INSERT INTO produtos (nome, descricao, preco, imagem, categoria) VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql_inserir);
    
    $stmt->bind_param("ssdss", $nome, $descricao, $preco, $imagem, $categoria);
    
    if ($stmt->execute()) {
        $mensagem_status = "Produto **{$nome}** cadastrado com sucesso!";
        $classe_status = 'success';
    } else {
        $mensagem_status = "Erro ao cadastrar produto: " . $stmt->error;
        $classe_status = 'error';
    }
    
    $stmt->close();
}


// ==============================================================================
// PARTE 2: Listar Produtos Existentes (READ)
// ==============================================================================
$sql_listar = "SELECT id, nome, preco, imagem, categoria FROM produtos ORDER BY id DESC";
$resultado = $conn->query($sql_listar);

if (!$resultado) {
    die("Erro ao listar produtos (Verifique a tabela 'produtos'): " . $conn->error);
}

$tem_produtos = $resultado->num_rows > 0;

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Produtos | Admin A-Z Vendas</title>
    
    <link rel="stylesheet" href="../../style.css"> 
    
    <link rel="stylesheet" href="../../css/dashbord.css"> 
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Estilo para a imagem na tabela */
        .produto-imagem {
            width: 50px;
            height: 50px; 
            object-fit: cover; 
            border-radius: 5px;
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
        </div>
        
        <h1>Painel de Gerenciamento de Produtos</h1>
    </header>

    <nav>
        <a href="dashboard.php">Dashboard</a> | 
        <a href="produtos_cadastro.php">Gerenciar Produtos</a> |
        <a href="../logout.php" class="logout-btn">Sair</a>
    </nav>
    
    <main class="container">
        
        <?php if ($mensagem_status): ?>
            <div class="mensagem-<?php echo $classe_status; ?>">
                <?php echo htmlspecialchars($mensagem_status); ?>
            </div>
        <?php endif; ?>
        
        <h2>Adicionar Novo Produto (CREATE)</h2>
        
        <form action="produtos_cadastro.php" method="POST">
            
            <label for="nome">Nome do Produto:</label>
            <input type="text" id="nome" name="nome" required>
            
            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" rows="3"></textarea>
            
            <label for="preco">Preço (Ex: 1999,99):</label>
            <input type="text" id="preco" name="preco" required pattern="[0-9]+([,\.][0-9]{2})?">

            <label for="categoria">Categoria:</label>
            <input type="text" id="categoria" name="categoria" required placeholder="Ex: celulares, pcs, acessorios">

            <label for="imagem">Caminho da Imagem (A partir da raiz do site):</label>
            <input type="text" id="imagem" name="imagem" required placeholder="Ex: imagens/nome_do_produto.jpg">
            
            <input type="submit" name="cadastrar" value="Cadastrar Produto">
        </form>

        <hr>
        
        <h2>Produtos Cadastrados (READ)</h2>

        <?php if ($tem_produtos): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagem</th> 
                        <th>Nome</th>
                        <th>Preço</th>
                        <th>Categoria</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    while($linha = $resultado->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?php echo $linha['id']; ?></td>
                        
                        <td>
                            <img 
                                src="<?php echo '../../' . htmlspecialchars($linha['imagem']); ?>" 
                                alt="Imagem de <?php echo htmlspecialchars($linha['nome']); ?>" 
                                class="produto-imagem"
                            >
                        </td>
                        
                        <td><?php echo htmlspecialchars($linha['nome']); ?></td>
                        <td>R$ <?php echo number_format($linha['preco'], 2, ',', '.'); ?></td>
                        <td><?php echo htmlspecialchars($linha['categoria']); ?></td>
                        
                        <td>
                            <a href="produtos_editar.php?id=<?php echo $linha['id']; ?>" class="acao editar">Editar</a>
                            
                            <a href="produtos_excluir.php?id=<?php echo $linha['id']; ?>" class="acao excluir" 
                               onclick="return confirm('ATENÇÃO: Tem certeza que deseja excluir o produto ID <?php echo $linha['id']; ?>?');">Excluir</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Nenhum produto cadastrado no momento.</p>
        <?php endif; ?>

    </main>
    
    <footer>
        <p>&copy; A-Z Vendas. Todos os direitos reservados.</p>
    </footer>

    <script src="../../java script/darkmode.js"></script>

<?php
$conn->close();
?>

</body>
</html>