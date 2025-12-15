<?php
// Inclui a segurança e a conexão
include 'verifica_admin.php'; 
include '../conexao.php'; 

$mensagem = '';
$produto = []; // Variável para armazenar os dados do produto

// =============================================================================
// PARTE 1: Lógica para CARREGAR os dados do produto (GET)
// =============================================================================
// O ID do produto a ser editado deve vir na URL (ex: editar_produto.php?id=5)
$id_produto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Se o formulário foi enviado (POST), o ID pode vir no campo hidden
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_produto = filter_input(INPUT_POST, 'id_produto', FILTER_VALIDATE_INT);
}

// Se não houver ID válido, redireciona de volta para a lista
if (!$id_produto) {
    $_SESSION['erro'] = "ID do produto não especificado ou inválido para edição.";
    header('Location: gerenciar_produtos.php');
    exit;
}

// Busca os dados atuais do produto no banco
$sql_select = "SELECT id, nome, descricao, preco, categoria, imagem FROM produtos WHERE id = ?";
$stmt_select = $conn->prepare($sql_select);
$stmt_select->bind_param("i", $id_produto);
$stmt_select->execute();
$resultado = $stmt_select->get_result();

if ($resultado->num_rows === 0) {
    $_SESSION['erro'] = "Produto não encontrado.";
    header('Location: gerenciar_produtos.php');
    exit;
}
$produto = $resultado->fetch_assoc();
$stmt_select->close();

// =============================================================================
// PARTE 2: Processar a ATUALIZAÇÃO (UPDATE) - Quando o formulário é enviado (POST)
// =============================================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. Receber e sanitizar os dados do formulário
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    
    // Converte o preço para formato de ponto para o banco (troca vírgula por ponto)
    $preco = str_replace(',', '.', $_POST['preco']);
    $preco = filter_var($preco, FILTER_VALIDATE_FLOAT); 
    
    // Mantém o caminho da imagem atual (se não houver upload novo)
    $caminho_imagem_bd = $produto['imagem']; 

    // 2. Lógica para UPLOAD e substituição da Imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $diretorio_destino = '../../imagens/'; // Pasta 'imagens' na raiz do seu projeto
        $nome_arquivo = basename($_FILES['imagem']['name']);
        
        // Garante um nome de arquivo único
        $nome_final = time() . '_' . $nome_arquivo; 
        $caminho_completo = $diretorio_destino . $nome_final;
        
        // Move o novo arquivo
        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho_completo)) {
            // Se houver uma imagem antiga e ela não for a imagem padrão, deleta-a (OPCIONAL, mas recomendado)
            if (!empty($produto['imagem']) && file_exists('../../' . $produto['imagem'])) {
                 unlink('../../' . $produto['imagem']); 
            }
            // Atualiza o caminho da imagem que será salvo no banco
            $caminho_imagem_bd = 'imagens/' . $nome_final;
        } else {
            $mensagem = 'Erro: Falha ao mover o novo arquivo de imagem. Dados não atualizados.';
        }
    }
    
    // 3. Validação e Query de Atualização
    if (!empty($nome) && $preco !== false && $preco > 0 && !empty($categoria)) {
        
        $sql_update = "UPDATE produtos SET nome = ?, descricao = ?, preco = ?, categoria = ?, imagem = ? WHERE id = ?";
        
        $stmt_update = $conn->prepare($sql_update);
        
        // 'ssddsi' significa: String, String, Double, String, String, Integer (para o ID)
        $stmt_update->bind_param("ssdsi", $nome, $descricao, $preco, $categoria, $caminho_imagem_bd, $id_produto);
        
        if ($stmt_update->execute()) {
            $_SESSION['sucesso'] = "Produto **{$nome}** atualizado com sucesso!";
            header('Location: gerenciar_produtos.php'); // Redireciona para a lista
            exit;
        } else {
            $mensagem = "Erro ao atualizar produto: " . $stmt_update->error;
        }
        
        $stmt_update->close();
    } elseif (empty($mensagem)) {
        // Mensagem de erro se alguma validação falhar no POST e não for um erro de imagem
        $mensagem = "Erro: Preencha todos os campos corretamente.";
    }
    
    // Rebusca os dados para o formulário exibir a versão mais recente em caso de erro
    // (Esta é uma forma de garantir que o formulário não perca os dados que o usuário tentou enviar)
    $produto = [
        'id' => $id_produto,
        'nome' => $nome,
        'descricao' => $descricao,
        'preco' => $preco,
        'categoria' => $categoria,
        'imagem' => $caminho_imagem_bd
    ];
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto | ID: <?php echo $produto['id'] ?? 'Novo'; ?></title>
    <link rel="stylesheet" href="../../css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* Estilos básicos para o formulário */
        .admin-form label { display: block; margin-top: 10px; font-weight: bold; }
        .admin-form input[type="text"], 
        .admin-form textarea,
        .admin-form select { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .admin-form input[type="submit"] { background-color: #ffc107; color: #333; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; margin-top: 20px; }
        .admin-form input[type="submit"]:hover { background-color: #e0a800; }
        .message-error { background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
        .current-image { margin-top: 10px; }
        .current-image img { max-width: 150px; height: auto; border: 1px solid #ddd; padding: 5px; }
    </style>
</head>
<body>
    
    <header>
        <h1>Painel de Administração | A-Z Vendas</h1>
        <nav class="admin-nav">
            <a href="./dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="./gerenciar_produtos.php"><i class="fas fa-box"></i> Produtos</a>
            <a href="../logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Sair</a>
        </nav>
    </header>

    <main class="container">
        <h2>✏️ Editar Produto (ID: <?php echo htmlspecialchars($produto['id'] ?? 'N/A'); ?>)</h2>

        <?php if (!empty($mensagem)): ?>
            <div class="message-error"><?php echo $mensagem; ?></div>
        <?php endif; ?>

        <form action="editar_produto.php" method="POST" class="admin-form" enctype="multipart/form-data">
            
            <input type="hidden" name="id_produto" value="<?php echo htmlspecialchars($produto['id'] ?? ''); ?>">
            
            <label for="nome">Nome do Produto:</label>
            <input type="text" id="nome" name="nome" required 
                   value="<?php echo htmlspecialchars($produto['nome'] ?? ''); ?>">
            
            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" rows="4" required><?php echo htmlspecialchars($produto['descricao'] ?? ''); ?></textarea>
            
            <label for="preco">Preço (R$):</label>
            <input type="text" id="preco" name="preco" required pattern="[0-9]+([,\.][0-9]{2})?" title="Use ponto ou vírgula para centavos" 
                   value="<?php echo number_format($produto['preco'] ?? 0, 2, ',', '.'); ?>">
            
            <label for="categoria">Categoria:</label>
            <select id="categoria" name="categoria" required>
                <option value="">-- Selecione --</option>
                <?php $current_cat = $produto['categoria'] ?? ''; ?>
                <option value="celulares" <?php if ($current_cat == 'celulares') echo 'selected'; ?>>Celulares</option>
                <option value="pcs" <?php if ($current_cat == 'pcs') echo 'selected'; ?>>PCs e Computadores</option>
                <option value="acessorios" <?php if ($current_cat == 'acessorios') echo 'selected'; ?>>Acessórios/Periféricos</option>
            </select>
            
            <div class="current-image">
                <p>Imagem Atual:</p>
                <?php if (!empty($produto['imagem'])): ?>
                    <img src="../../<?php echo htmlspecialchars($produto['imagem']); ?>" alt="Imagem atual do produto">
                    <p><small>Caminho: <?php echo htmlspecialchars($produto['imagem']); ?></small></p>
                <?php else: ?>
                    <p>Nenhuma imagem cadastrada.</p>
                <?php endif; ?>
            </div>
            
            <label for="imagem">Trocar Imagem do Produto (Opcional):</label>
            <input type="file" id="imagem" name="imagem" accept="image/*">
            <p><small>Deixe em branco para manter a imagem atual.</small></p>
            
            <input type="submit" value="Salvar Alterações">
            
            <a href="./gerenciar_produtos.php" style="display:inline-block; margin-top:15px;">
                <i class="fas fa-arrow-left"></i> Voltar para a lista
            </a>

        </form>

    </main>

</body>
</html>