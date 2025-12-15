<?php
// admin/usuario_visualizar.php

// 1. Inclui a segurança (verifica se é admin) e a conexão
include 'verifica_admin.php'; 
include '../conexao.php'; // Caminho para a conexão (assumindo que está um nível acima)

$id_usuario = null;
$usuario = null;
$mensagem_status = '';
$classe_status = '';

// Captura e limpa mensagens de status (sucesso/erro) da sessão (se houver)
if (isset($_SESSION['mensagem'])) {
    $mensagem_status = $_SESSION['mensagem'];
    // Define a classe CSS baseada no conteúdo da mensagem (melhor para dashbord.css)
    $classe_status = (strpos($mensagem_status, 'sucesso') !== false) ? 'mensagem-sucesso' : 'mensagem-erro';
    unset($_SESSION['mensagem']);
}

// =============================================================================
// PARTE 1: VALIDAÇÃO DO ID E BUSCA DO USUÁRIO
// =============================================================================

// 1. Verificar se o ID do usuário foi passado na URL (método GET)
$id_usuario = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// Se o ID for inválido ou não existir, redireciona
if (!$id_usuario) {
    $_SESSION['mensagem'] = "ID do usuário não especificado ou inválido para visualização.";
    header('Location: controle_usuarios.php');
    exit;
}

// 2. Buscar o usuário no banco de dados (Usando Prepared Statement por segurança)
// NOTA: Nunca selecione o campo 'senha'
$sql_selecionar = "SELECT id, nome, email, perfil, data_cadastro FROM usuarios WHERE id = ?";
$stmt_select = $conn->prepare($sql_selecionar);

if (!$stmt_select) {
    die("Erro na preparação da consulta: " . $conn->error);
}

$stmt_select->bind_param("i", $id_usuario);
$stmt_select->execute();
$resultado = $stmt_select->get_result();

// 3. Verificar se o usuário existe
if ($resultado->num_rows === 1) {
    $usuario = $resultado->fetch_assoc();
    
    // Formata a data de cadastro para o padrão brasileiro
    $data_cadastro_obj = new DateTime($usuario['data_cadastro']);
    $data_cadastro_formatada = $data_cadastro_obj->format('d/m/Y \à\s H:i:s');
    
} else {
    // Redireciona com erro se o usuário não for encontrado
    $_SESSION['mensagem'] = "Usuário ID {$id_usuario} não encontrado no banco de dados.";
    header("Location: controle_usuarios.php");
    $stmt_select->close();
    $conn->close();
    exit;
}

$stmt_select->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualizar Usuário | Admin A-Z Vendas</title>
    
    <link rel="stylesheet" href="../../css/dashbord.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
</head>
<body>
    
    <header>
        <div class="header-buttons">
            <button id="theme-toggle" class="theme-button" aria-label="Alternar Tema">
                <i class="fas fa-sun"></i> 
                <span>Modo Claro</span>
            </button>
        </div>
        
        <h1>Visualizar Usuário (ID: <?php echo $id_usuario; ?>)</h1>
    </header>

    <nav>
        <a href="dashboard.php">Dashboard</a> | 
        <a href="produtos_cadastro.php">Gerenciar Produtos</a> |
        <a href="controle_usuarios.php">Gerenciar Usuários</a> |
        <a href="controle_pedidos.php">Ver Registros de Compras</a> |
        <a href="../logout.php" class="logout-btn">Sair</a>
    </nav>

    <main class="container">
        
        <?php if ($mensagem_status): ?>
            <p class="<?php echo $classe_status; ?>"><?php echo htmlspecialchars($mensagem_status); ?></p>
        <?php endif; ?>

        <h2>Detalhes do Usuário: <?php echo htmlspecialchars($usuario['nome']); ?></h2>

        <section class="detalhes-usuario">
            
            <div class="detalhe-item">
                <strong>ID:</strong> <?php echo htmlspecialchars($usuario['id']); ?>
            </div>
            
            <div class="detalhe-item">
                <strong>Nome Completo:</strong> <?php echo htmlspecialchars($usuario['nome']); ?>
            </div>
            
            <div class="detalhe-item">
                <strong>E-mail:</strong> <?php echo htmlspecialchars($usuario['email']); ?>
            </div>
            
            <div class="detalhe-item">
                <strong>Perfil/Nível:</strong> 
                <?php echo htmlspecialchars(ucfirst($usuario['perfil'])); ?> 
                <?php if ($usuario['perfil'] === 'admin'): ?>
                    <span style="color: var(--cor-secundaria); font-weight: bold;">(Administrador)</span>
                <?php endif; ?>
            </div>
            
            <div class="detalhe-item">
                <strong>Data de Cadastro:</strong> <?php echo $data_cadastro_formatada; ?>
            </div>

        </section>

        <section class="botoes-acao">
            <a href="controle_usuarios.php" class="acao visualizar">Voltar para Controle de Usuários</a>
            
            <a href="usuario_editar.php?id=<?php echo $usuario['id']; ?>" class="acao editar">Editar Usuário</a>
            
            <a href="usuario_excluir.php?id=<?php echo $usuario['id']; ?>" class="acao excluir" 
               onclick="return confirm('ATENÇÃO: Tem certeza que deseja EXCLUIR o usuário: <?php echo htmlspecialchars($usuario['nome']); ?>?');">Excluir Usuário</a>
        </section>

    </main>

    <script src="../../java script/darkmode.js"></script>
</body>
</html>