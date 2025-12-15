<?php
// admin/produtos_editar.php

include 'verifica_admin.php'; // Proteção de Acesso
include '../conexao.php';    // Inclui a conexão com o banco

$mensagem_status = '';
$classe_status = '';
$produto = null;
$id_produto = null;
$preco_formatado = '';

// ==============================================================================
// PARTE 1: Processar a ATUALIZAÇÃO (UPDATE)
// O ID do produto é obtido do campo oculto do formulário (POST)
// ==============================================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['atualizar'])) {
    
    // 1. Receber e validar os dados do formulário
    $id_produto = filter_input(INPUT_POST, 'id_produto', FILTER_VALIDATE_INT);
    $nome = $_POST['nome'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    
    // Converte vírgula para ponto e garante que é um float
    $preco_bruto = str_replace(',', '.', $_POST['preco'] ?? '0.00'); 
    $preco = (float) $preco_bruto;

    // O campo 'imagem' contém o caminho 'imagens/nome.jpg'
    $imagem = $_POST['imagem'] ?? 'imagens/placeholder.jpg'; 

    if ($id_produto) {
        // 2. Criar a query SQL para atualização (Prepared Statement por segurança)
        $sql_update = "UPDATE produtos SET nome = ?, descricao = ?, preco = ?, imagem = ?, categoria = ? WHERE id = ?";
        
        $stmt_update = $conn->prepare($sql_update);
        
        // Parâmetros: s (string), s (string), d (double), s (string), s (string), i (integer)
        $stmt_update->bind_param("ssdssi", $nome, $descricao, $preco, $imagem, $categoria, $id_produto);
        
        if ($stmt_update->execute()) {
            $mensagem_status = "Produto **{$nome}** atualizado com sucesso!";
            $classe_status = 'success';
        } else {
            $mensagem_status = "Erro ao atualizar produto: " . $stmt_update->error;
            $classe_status = 'error';
        }
        $stmt_update->close();
    } else {
        $mensagem_status = "ID do produto inválido para atualização.";
        $classe_status = 'error';
    }
}


// ==============================================================================
// PARTE 2: Buscar o Produto (Sempre executada para popular o formulário)
// Se for POST, usa o ID do POST. Se for GET (primeiro acesso), usa o ID do GET.
// ==============================================================================

// Prioriza o ID do POST se houver uma tentativa de atualização, caso contrário, usa o ID da URL.
if (!$id_produto) {
    $id_produto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
}

// Garante que temos um ID válido para buscar
if (!$id_produto) {
    // Redireciona para a listagem se o ID estiver faltando ou for inválido
    $_SESSION['erro'] = "ID do produto não especificado ou inválido.";
    header('Location: produtos_cadastro.php');
    exit;
}

// Buscar os dados do produto (usando Prepared Statement)
$sql_fetch = "SELECT id, nome, descricao, preco, imagem, categoria FROM produtos WHERE id = ?";
$stmt_fetch = $conn->prepare($sql_fetch);

if (!$stmt_fetch) {
    die("Erro na preparação da consulta de busca: " . $conn->error);
}

$stmt_fetch->bind_param("i", $id_produto);
$stmt_fetch->execute();
$resultado = $stmt_fetch->get_result();

// Verifica se o produto foi encontrado
if ($resultado->num_rows === 1) {
    $produto = $resultado->fetch_assoc();
    // Formata o preço para exibir no campo de input
    $preco_formatado = number_format($produto['preco'], 2, ',', '.'); 
} else {
    $_SESSION['erro'] = "Produto ID {$id_produto} não encontrado no banco de dados.";
    header('Location: produtos_cadastro.php');
    exit;
}

$stmt_fetch->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto ID <?php echo $id_produto; ?> | Admin A-Z Vendas</title>
    
    <link rel="stylesheet" href="../../style.css"> 
    <link rel="stylesheet" href="../../css/dashbord.css"> 
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .produto-imagem-preview {
            max-width: 200px; /* Limita o tamanho da pré-visualização */
            height: auto;
            border: 2px solid var(--cor-primaria);
            margin: 15px 0;
            display: block;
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
        
        <h1>Editar Produto: <?php echo htmlspecialchars($produto['nome']); ?></h1>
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
        
        <h2>Detalhes do Produto (ID: <?php echo $id_produto; ?>)</h2>
        
        <?php 
            $caminho_imagem_web = '../../' . htmlspecialchars($produto['imagem']);
        ?>
        <img 
            src="<?php echo $caminho_imagem_web; ?>" 
            alt="Pré-visualização da imagem atual" 
            class="produto-imagem-preview"
        >

        <form action="produtos_editar.php" method="POST">
            
            <input type="hidden" name="id_produto" value="<?php echo $produto['id']; ?>">
            
            <label for="nome">Nome do Produto:</label>
            <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($produto['nome']); ?>" required>
            
            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" rows="4"><?php echo htmlspecialchars($produto['descricao']); ?></textarea>
            
            <label for="preco">Preço (Ex: 1999,99):</label>
            <input type="text" id="preco" name="preco" value="<?php echo $preco_formatado; ?>" required pattern="[0-9]+([,\.][0-9]{2})?">

            <label for="categoria">Categoria:</label>
            <input type="text" id="categoria" name="categoria" value="<?php echo htmlspecialchars($produto['categoria']); ?>" required>

            <label for="imagem">Caminho da Imagem :</label>
            <input type="text" id="imagem" name="imagem" value="<?php echo htmlspecialchars($produto['imagem']); ?>" required>
            
            <input type="submit" name="atualizar" value="Salvar Alterações">
            
            <a href="produtos_cadastro.php" class="acao visualizar" style="margin-left: 10px;">Voltar para Listagem</a>
        </form>

    </main>
    
    <footer>
        <p>&copy; A-Z Vendas. Todos os direitos reservados.</p>
    </footer>

    <script src="../../java script/darkmode.js"></script>

</body>
</html>