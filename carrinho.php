<?php
session_start();

// Inclui o arquivo de conexão (usado principalmente para o cabeçalho/rodapé se necessário)
require 'conexao.php'; 

// Variáveis para mensagens de notificação (sucesso/erro)
$mensagem_sucesso = $_SESSION['sucesso'] ?? '';
$mensagem_erro = $_SESSION['erro'] ?? '';

// Limpa as mensagens após exibição
unset($_SESSION['sucesso']);
unset($_SESSION['erro']);

// Variável que contém todos os itens do carrinho (ou array vazio se não houver)
$carrinho_itens = $_SESSION['carrinho'] ?? [];
$total_carrinho = 0; // Inicializa o total
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seu Carrinho - A-Z Vendas</title>
    <link rel="stylesheet" href="../css/produtos.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
    
    <style>
        /* Estilos básicos para a tabela do carrinho */
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .cart-table th, .cart-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
            vertical-align: middle;
        }
        .cart-table th {
            background-color: #f8f8f8;
        }
        .cart-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
        }
        .quantity-controls a {
            text-decoration: none;
            padding: 5px 10px;
            margin: 0 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #fff;
        }
        .quantity-controls a:hover {
            background-color: #f0f0f0;
        }
        .remove-btn {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }
        .cart-summary {
            float: right;
            width: 300px;
            border: 1px solid #ddd;
            padding: 20px;
            margin-top: 20px;
        }
        .cart-summary h3 {
            margin-top: 0;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .checkout-btn {
            display: block;
            width: 100%;
            padding: 15px;
            background-color: #28a745; /* Cor de sucesso/checkout */
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1.1em;
            margin-top: 20px;
        }
        /* Estilos para mensagens de notificação */
        .notification-message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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
            <span>Carrinho (<?php echo count($carrinho_itens); ?>)</span>
        </a>

    </div>
        <h1>A-Z Venda e revenda de produtos</h1>
    </header>
    
    <nav class="menu">
        <a href="../index.php">Home</a> | 
        <a href="./produtos.php">Produtos</a> | 
        <a href="./contato.php">Contato</a> 
    </nav>
    
    <main class="container"> 
        <h2>🛍️ Seu Carrinho de Compras</h2>
        
        <?php if (!empty($mensagem_sucesso)): ?>
            <div class="notification-message success"><?php echo $mensagem_sucesso; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($mensagem_erro)): ?>
            <div class="notification-message error"><?php echo $mensagem_erro; ?></div>
        <?php endif; ?>

        <?php if (empty($carrinho_itens)): ?>
            <p>Seu carrinho está vazio. <a href="categorias.php">Continue comprando!</a></p>
        <?php else: ?>
            
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Nome</th>
                        <th>Preço Unitário</th>
                        <th>Quantidade</th>
                        <th>Subtotal</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach ($carrinho_itens as $item_id => $item): 
                        // Calcula o subtotal do item
                        $subtotal = $item['preco'] * $item['quantidade'];
                        $total_carrinho += $subtotal; // Acumula no total geral
                    ?>
                    <tr>
                        <td>
                            <img src="<?php echo '../' . htmlspecialchars($item['imagem']); ?>" alt="<?php echo htmlspecialchars($item['nome']); ?>" class="cart-img">
                        </td>
                        <td><?php echo htmlspecialchars($item['nome']); ?></td>
                        <td>R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?></td>
                        <td>
                            <div class="quantity-controls">
                                <a href="atualizar_carrinho.php?id=<?php echo $item_id; ?>&acao=diminuir">-</a>
                                
                                <span><?php echo $item['quantidade']; ?></span>
                                
                                <a href="atualizar_carrinho.php?id=<?php echo $item_id; ?>&acao=aumentar">+</a>
                            </div>
                        </td>
                        <td>R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></td>
                        <td>
                            <a href="atualizar_carrinho.php?id=<?php echo $item_id; ?>&acao=remover" class="remove-btn">Remover</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-summary">
                <h3>Resumo do Pedido</h3>
                <p>Total de Itens: **<?php echo count($carrinho_itens); ?>**</p>
                <p style="font-size: 1.5em; font-weight: bold; color: #007bff;">Total a Pagar: R$ <?php echo number_format($total_carrinho, 2, ',', '.'); ?></p>
                
                <a href="checkout.php" class="checkout-btn">Finalizar Compra</a>
            </div>
            
            <div style="clear: both;"></div> <?php endif; ?>
    </main>
    
    <footer>
        <p>&copy;A-Z Vendas. Todos os direitos reservados.</p>
    </footer>
    
    <script src="../java script/darkmode.js"></script>
    <?php $conn->close(); ?>
</body>
</html>