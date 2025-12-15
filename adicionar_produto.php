<?php
// Inclui a segurança e a conexão
include 'verifica_admin.php'; 
include '../conexao.php'; 

$mensagem = ''; // Variável para mensagens de status

// =============================================================================
// PARTE 1: Processar o Cadastro (CREATE) - Quando o formulário é enviado (POST)
// =============================================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. Receber e sanitizar os dados do formulário
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao'] ?? '');
    $categoria = trim($_POST['categoria'] ?? '');
    
    // Converte o preço para um formato adequado ao banco de dados (troca vírgula por ponto)
    $preco = str_replace(',', '.', $_POST['preco']);
    $preco = filter_var($preco, FILTER_VALIDATE_FLOAT); // Garante que é um float
    
    $caminho_imagem = ''; // Inicializa o caminho da imagem

    // 2. Lógica para UPLOAD da Imagem
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        // ATENÇÃO: Verifique se este diretório existe no seu projeto!
        $diretorio_destino = '../../imagens/'; // Pasta 'imagens' na raiz do seu projeto
        
        // Garante que o diretório existe
        if (!is_dir($diretorio_destino)) {
            mkdir($diretorio_destino, 0777, true);
        }

        $nome_arquivo = basename($_FILES['imagem']['name']);
        
        // Garante um nome de arquivo único para evitar colisões
        $nome_final = time() . '_' . $nome_arquivo; 
        $caminho_completo = $diretorio_destino . $nome_final;
        
        // Tenta mover o arquivo
        if (move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho_completo)) {
            // O caminho armazenado no banco deve ser relativo à raiz do site
            // 'imagens/nome_do_arquivo.jpg'
            $caminho_imagem = 'imagens/' . $nome_final;
        } else {
            $mensagem = "Erro ao mover o arquivo de imagem para o destino.";
        }
    }

    // 3. Validação final e Inserção no Banco
    if ($preco !== false && $caminho_imagem != '') {
        $sql_inserir = "INSERT INTO produtos (nome, descricao, preco, categoria, imagem) VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql_inserir);
        
        // 'sdsds' significa: String, String, Decimal (double), String, String
        // ATENÇÃO: A tabela 'produtos' deve ter as colunas 'nome', 'descricao', 'preco', 'categoria' e 'imagem'
        $stmt->bind_param("sdsds", $nome, $descricao, $preco, $categoria, $caminho_imagem);
        
        if ($stmt->execute()) {
            $mensagem = "Produto **{$nome}** cadastrado com sucesso!";
            // Limpa as variáveis POST para não preencherem o formulário novamente
            $_POST = []; 
        } else {
            $mensagem = "Erro ao cadastrar produto: " . $stmt->error;
        }
        
        $stmt->close();
    } elseif ($caminho_imagem == '') {
        $mensagem = "Erro: A imagem não foi enviada ou o upload falhou.";
    } else {
        $mensagem = "Erro: Preço inválido.";
    }
}

// =============================================================================
// PARTE 2: Estrutura HTML do Formulário
// =============================================================================
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Produto | Admin A-Z Vendas</title>
    <link rel="stylesheet" href="../../css/dashbord.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        /* Contêiner que envolve o input e o botão visual */
        .custom-file-upload {
            margin-bottom: 20px;
        }
        
        /* 1. Esconde o input nativo, mas o mantém funcional */
        .custom-file-upload input[type="file"] {
            display: none; 
        }

        /* 2. Estiliza o botão visual que o usuário clica */
        .btn-upload-visual {
            /* Cores do tema (Laranja ou verde para upload, você escolhe!) */
            background-color: var(--cor-primaria); /* Usando a cor primária (Laranja) */
            color: var(--cor-fundo);              /* Texto branco */
            padding: 10px 15px; 
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            display: inline-flex; /* Para alinhar o ícone e o texto */
            align-items: center;
            gap: 8px; /* Espaço entre o ícone e o texto */
            transition: background-color 0.3s;
        }

        .btn-upload-visual:hover {
            background-color: #e07b00; /* Um tom mais escuro no hover */
        }
        
        /* 3. Exibição do Nome do Arquivo */
        #file-name-display {
            display: block;
            margin-top: 10px;
            font-size: 0.9em;
            color: var(--cor-texto); /* Usa a cor do texto do tema */
            padding: 5px 0;
            font-style: italic;
        }
        
        /* Estilos de Mensagem (se existirem no seu CSS principal, pode remover) */
        .mensagem-sucesso { color: green; font-weight: bold; margin-bottom: 15px; }
        .mensagem-erro { color: red; font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>

    <header>
        <h1>Adicionar Novo Produto</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a> | 
            <a href="produtos_cadastro.php">Gerenciar Produtos</a> |
            <a href="../logout.php" class="logout-btn">Sair</a>
        </nav>
    </header>

    <main class="container">
        
        <?php 
        // Exibe a mensagem de status (sucesso ou erro)
        if (!empty($mensagem)) {
            $classe = (strpos($mensagem, 'sucesso') !== false) ? 'mensagem-sucesso' : 'mensagem-erro';
            echo "<p class='{$classe}'>{$mensagem}</p>";
        }
        ?>

        <form action="adicionar_produto.php" method="POST" enctype="multipart/form-data">
            
            <h2>Informações do Produto</h2>
            
            <label for="nome">Nome do Produto:</label>
            <input type="text" id="nome" name="nome" required value="<?php echo htmlspecialchars($_POST['nome'] ?? ''); ?>">
            
            <label for="descricao">Descrição:</label>
            <textarea id="descricao" name="descricao" rows="4" required><?php echo htmlspecialchars($_POST['descricao'] ?? ''); ?></textarea>
            
            <label for="preco">Preço (R$):</label>
            <input type="text" id="preco" name="preco" required pattern="[0-9]+([,\\.][0-9]{2})?" title="Use ponto ou vírgula para centavos" value="<?php echo htmlspecialchars($_POST['preco'] ?? ''); ?>">
            
            <label for="categoria">Categoria:</label>
            <select id="categoria" name="categoria" required>
                <option value="">-- Selecione --</option>
                <option value="celulares" <?php if (isset($_POST['categoria']) && $_POST['categoria'] == 'celulares') echo 'selected'; ?>>Celulares</option>
                <option value="pcs" <?php if (isset($_POST['categoria']) && $_POST['categoria'] == 'pcs') echo 'selected'; ?>>PCs e Computadores</option>
                <option value="acessorios" <?php if (isset($_POST['categoria']) && $_POST['categoria'] == 'acessorios') echo 'selected'; ?>>Acessórios</option>