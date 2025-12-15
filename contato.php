<?php
session_start();
// Verifica se a sessão foi iniciada antes de qualquer HTML
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nossa História e Contato - A-Z Vendas</title>
    <link rel="stylesheet" href="../css/contato.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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

    </div>

    <h1>A-Z Venda e revenda de produtos</h1>
</header>
 <nav class="menu">
        <a href="../index.php">Home</a> | 
        <a href="../php/produtos.php">Produtos</a> | 
        <a href="../php/contato.php">Contato</a> 
    </nav>
    
    <main class="container"> 
        <h1>Conheça um pouco mais sobre a nossa historia</h1>
        
        <section class="historia-empresa">
            <p>A A-Z Vendas e Peças nasceu da paixão por eletrônicos e do desejo de oferecer produtos de alta qualidade a preços acessíveis. Desde a nossa fundação, temos como missão conectar pessoas à tecnologia, seja através da venda direta ou da oportunidade de revenda.</p>
            <p>Acreditamos em parcerias sólidas e na transparência. Nossa linha de produtos é cuidadosamente selecionada para garantir o melhor custo-benefício, e nossa história é construída com o sucesso dos nossos clientes e revendedores.</p>
        </section>
        
        <section class="fale-conosco"> 
            
            <h2>Envie uma mensagem rapida</h2> 
            
            <form action="#" onsubmit="exibirAviso(event)" class="contact-form">
                
                <label for="nome">Seu Nome:</label>
                <input type="text" id="nome" name="nome" required placeholder="Seu nome completo">

                <label for="email">Seu E-mail:</label>
                <input type="email" id="email" name="email" required placeholder="seu.email@exemplo.com">

                <label for="assunto">Assunto:</label>
                <select id="assunto" name="assunto" required>
                    <option value="">-- Selecione o Assunto --</option>
                    <option value="Duvida">Dúvida sobre Produtos</option>
                    <option value="Suporte">Suporte Técnico / Pedido</option>
                    <option value="Revenda">Interesse em Revender</option>
                    <option value="Outro">Outro Assunto</option>
                </select>
                
                <label for="mensagem">Mensagem:</label>
                <textarea id="mensagem" name="mensagem" rows="6" required placeholder="Escreva sua mensagem aqui..."></textarea>

                <input type="submit" value="Enviar Mensagem">
            </form>

        </section>
    </main>
    
    <footer>
           <p>&copy;A-Z Vendas. Todos os direitos reservados.</p>
    </footer>

    <script src="../java script/contato_aviso.js"></script>
    <script src="../java script/darkmode.js"></script>
</body>
</html>