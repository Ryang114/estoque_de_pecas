<?php
// =================================================================
// 1. BLOCO PHP NO TOPO (Verificação segura da sessão)
// Garante que a sessão só seja iniciada uma vez, eliminando o "Notice".
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Coleta e formata o aviso de redirecionamento (do detalhes_produto.php)
// Usamos o estilo inline que você forneceu para manter a estrutura original
$aviso_html = '';
if (isset($_SESSION['aviso_login'])) {
    $aviso_login = htmlspecialchars($_SESSION['aviso_login']);
    $aviso_html = '
    <div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 15px; margin: 20px auto; max-width: 400px; border-radius: 5px; text-align: center;">
        <strong>Atenção!</strong> ' . $aviso_login . '
    </div>';
    unset($_SESSION['aviso_login']); 
}

// 3. Coleta e formata mensagens gerais de erro/sucesso
$mensagem_html = '';

if (isset($_SESSION['erro'])) {
    $mensagem_status = htmlspecialchars($_SESSION['erro']);
    // Estilo inline do seu código original para erro
    $mensagem_html = '<p style="color: red; background-color: #ffdddd; border: 1px solid red; padding: 10px; text-align: center; font-weight: bold; margin: 10px;">' . $mensagem_status . '</p>';
    unset($_SESSION['erro']);
} elseif (isset($_SESSION['msg_sucesso'])) {
    $mensagem_status = htmlspecialchars($_SESSION['msg_sucesso']);
    // Estilo inline do seu código original para sucesso
    $mensagem_html = '<p style="color: green; background-color: #ddffdd; border: 1px solid green; padding: 10px; text-align: center; font-weight: bold; margin: 10px;">' . $mensagem_status . '</p>';
    unset($_SESSION['msg_sucesso']);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - A-Z Vendas</title>
    <link rel="stylesheet" href="../css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    
    <?php echo $aviso_html; ?>
    
    <?php echo $mensagem_html; ?>

    <header>
        <h1>A-Z Venda e revenda de produtos</h1>
        
        <button id="theme-toggle" class="theme-button" aria-label="Alternar Tema">
            <i class="fas fa-sun"></i> 
            <span>Modo Claro</span>
        </button>
    </header>
    
    <nav class="menu">
        <a href="../index.php">Home</a> | 
        <a href="../php/produtos.php">Produtos</a> | 
        <a href="../php/contato.php">Contato</a> 
    </nav>
    
    <main class="container"> 
        <h1>Login</h1>
        
        <form id="form-login" method="POST" action="processa_login.php">
            
            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required placeholder="seu.email@exemplo.com">

            <label for="senha">Senha:</label>
            <div class="input-password-group"> 
                <input type="password" id="senha" name="senha" required placeholder="Sua senha">
                <button type="button" class="toggle-password" data-target="senha" aria-label="Mostrar/Ocultar Senha">
                    <i class="fas fa-eye-slash"></i> 
                </button>
            </div>
            
            <input type="submit" value="Fazer Login">

            <p class="link-cadastro">Ainda não tem conta? <a href="cadastro_usuario.php">Cadastre-se</a></p>
        </form>
    </main>
    
    <footer>
        <p>&copy;A-Z Vendas. Todos os direitos reservados.</p>
    </footer>
    
    <script src="../java script/darkmode.js"></script>
    <script src="../java script/login.js"></script>
</body>
</html>