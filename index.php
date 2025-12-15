<?php
session_start();
// Opcional: include 'conexao.php'; se precisar de dados do banco aqui

// Verifica se há uma mensagem de erro ou sucesso na sessão
$mensagem_status = '';
$classe_status = '';
if (isset($_SESSION['erro'])) {
    $mensagem_status = $_SESSION['erro'];
    $classe_status = 'error';
    unset($_SESSION['erro']);
} elseif (isset($_SESSION['sucesso'])) {
    $mensagem_status = $_SESSION['sucesso'];
    $classe_status = 'success';
    unset($_SESSION['sucesso']);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    </head>
<body>
    
    <header>
        </header>
    
    <?php if ($mensagem_status): ?>
        <div class="<?php echo $classe_status; ?>" style="text-align: center; padding: 10px; margin: 10px 0; border: 1px solid;">
            <?php echo htmlspecialchars($mensagem_status); ?>
        </div>
    <?php endif; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A-Z Vendas e Peças de eletronnicos</title>
    <link rel="stylesheet" href="style.css">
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
                <a href="./php/logout.php" class="logout-link" title="Sair da Conta">(Sair)</a>
            </div>
        <?php else: ?>
            <a href="./php/login.php" class="login-icon" title="Acessar Conta">
                <i class="fas fa-user-circle"></i> 
                <span>Acessar Conta</span> 
            </a>
        <?php endif; ?>
        
    </div>

    <h1>A-Z Venda e revenda de produtos</h1>
</header>
    
    <nav class="menu">
        <a href="../index.php">Home</a> | 
        <a href="./php/categorias.php">Produtos</a> | 
        <a href="./php/contato.php">Contato</a> 
    </nav>
    <main>
            <section id="welcome" class="welcome-section">
                <h2>Bem-vindo à A-Z Vendas e Peças</h2>
                <p>Seu destino de confiança para eletrônicos e oportunidades de revenda!</p>
                <a href="./php/produtos.php" class="cta-button">Ver Produtos</a>
            </section>
            <br><br>

            <section id="categories" class="featured-categories">
                <h2>Categorias em Destaque</h2>
                <div class="category-grid">
                    <div class="category-card">
                        <h3>PC's</h3>
                        <p>Modelos de alta resolução para todos os usos tanto p estudo tanto p games.</p>
                        <a href="./php/pcs.php">Ver mais</a>
                    </div>
                    <div class="category-card">
                        <h3>Acessórios</h3>
                        <p>Cabos, carregadores e periféricos essenciais.</p>
                        <a href="./php/acessorios.php">Ver mais</a>
                    </div>
                    <div class="category-card">
                        <h3>Peças de Reposição</h3>
                        <p>Componentes originais para reparos de eletrônicos.</p>
                        <a href="#">Ver mais</a>
                    </div>
                </div>
            </section>
            <br><br>

            <section id="resell" class="resell-cta">
                <h2>Quer Revender Nossos Produtos?</h2>
                <p>Junte-se ao nosso programa de revenda e aumente seus lucros com produtos de qualidade.</p>
                <a href="/cadastro_usuario.php" class="cta-button">Quero Revender</a>
            </section>
            <br><br>

            <section id="why-us" class="why-us">
                <h2>Por que escolher a A-Z?</h2>
                <ul>
                    <ol>Qualidade Garantida</ol>
                    <ol>Preços Competitivos</ol>
                    <ol>Suporte ao Cliente Dedicado</ol>
                    <ol>Variedade de Produtos</ol>
                </ul>
            </section>
        </main>
    
        <footer>
            
            <div class="footer-desenvolvedor">
                <h3>Desenvovido por:</h3><br>
                <img src="./imagens/Ryan.jpeg" alt="Ryan Gomes" class="minha-foto">
                <strong>Ryan Gomes</strong><br><br><br>
             <div class="social-links">
                    <a href="https://www.instagram.com/ryangomes7239/" target="_blank" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    
                    <a href="https://www.linkedin.com/feed/?trk=sem-ga_campid.12619604099_asid.149519181115_crid.725790844702_kw.linkedin_d.c_tid.kwd-148086543_n.g_mt.e_geo.9100827" target="_blank" aria-label="LinkedIn">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    
                    <a href="https://github.com/Ryang114/Ryang114" target="_blank" aria-label="GitHub">
                        <i class="fab fa-github"></i>
                    </a>
                </div>
            </div>
            
            <p>&copy; 2025 A-Z Vendas e Peças. Todos os direitos reservados.</p>
        </footer>

       <script src="./java script/darkmode.js"></script>
    </body>
</html>