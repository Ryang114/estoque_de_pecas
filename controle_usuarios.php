<?php
// admin/controle_usuarios.php

// 1. Inclui o script de proteção de acesso e a conexão com o banco
include 'verifica_admin.php'; 
include '../conexao.php'; 

// Variável para armazenar mensagens de status (sucesso/erro)
$mensagem = $_SESSION['mensagem'] ?? '';
unset($_SESSION['mensagem']); 

// =============================================================================
// PARTE 1: BUSCAR TODOS OS USUÁRIOS
// =============================================================================

$sql_selecionar = "SELECT id, nome, email, perfil FROM usuarios ORDER BY id DESC";
$resultado = $conn->query($sql_selecionar);

if (!$resultado) {
    die("Erro ao listar usuários: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    
    <title>Controle de Usuários | Admin A-Z Vendas</title>
    
    <link rel="stylesheet" href="../../style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../../css/controle_admin.css">
    
</head>
<body>
    
    <header>
        <div class="header-buttons">
            <button id="theme-toggle" class="toggle-theme-btn" aria-label="Alternar Tema">
                <i class="fas fa-moon"></i> 
                <i class="fas fa-sun"></i> 
                <span>Modo Escuro</span>
            </button>
        </div>
        <h1>A-Z Venda e revenda de produtos (Admin)</h1>
    </header>
    
    <nav class="menu">
        <a href="../index.php">Home (Site)</a> | 
        <a href="controle_pedidos.php">Pedidos</a> |
        <a href="produtos_crud.php">Produtos</a>
    </nav>

    <main class="container"> 
        <div class="dashboard-content">

            <?php if (!empty($mensagem)): ?>
                <div class="notification-message success"><?php echo $mensagem; ?></div>
            <?php endif; ?>

            <h2><i class="fas fa-users"></i> Visualização de Usuários Cadastrados</h2>
            
            <?php if ($resultado->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Perfil</th>
                            <th>Ações</th> 
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($usuario = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($usuario['id']); ?></td>
                            <td><?php echo htmlspecialchars($usuario['nome']); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($usuario['email'])); ?></td>
                            <td><?php echo htmlspecialchars(ucfirst($usuario['perfil'])); ?></td>
                            <td>
                                <a href="usuario_visualizar.php?id=<?php echo $usuario['id']; ?>" class="acao visualizar"><i class="fas fa-eye"></i> Consultar</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <p>Nenhum usuário cadastrado no momento.</p>
            <?php endif; ?>

        </div>
    </main>

    <footer>
        <p>&copy; A-Z Vendas Admin. Todos os direitos reservados.</p>
    </footer>

    <script src="../../java script/darkmode.js"></script> 
    
    <?php $conn->close(); ?>
</body>
</html>
