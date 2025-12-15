<?php
// Inclui a segurança e a conexão
include 'verifica_admin.php'; 
include '../conexao.php'; 

// LÓGICA DE EXIBIÇÃO DE MENSAGENS (Sucesso/Erro após ações)
// Verifica se há mensagens salvas na sessão após uma ação (ex: exclusão)
$mensagem_sucesso = $_SESSION['sucesso'] ?? '';
$mensagem_erro = $_SESSION['erro'] ?? '';
unset($_SESSION['sucesso']);
unset($_SESSION['erro']);

// LÓGICA DE BUSCA DE TODOS OS PRODUTOS DA TABELA 'produtos'
$sql = "SELECT id, nome, preco, categoria, imagem FROM produtos ORDER BY id DESC";
$resultado = $conn->query($sql);

if (!$resultado) {
    die("Erro ao listar produtos: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Produtos</title>
    <link rel="stylesheet" href="../../css/admin.css"> <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        .product-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .product-table th, .product-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .product-table th { background-color: #f2f2f2; }
        .action-btns a, .action-btns button { margin-right: 5px; padding: 5px 10px; text-decoration: none; border: none; cursor: pointer; border-radius: 4px; }
        .btn-edit { background-color: #ffc107; color: #333; }
        .btn-delete { background-color: #dc3545; color: white; }
        .btn-new { display: inline-block; background-color: #28a745; color: white; padding: 10px 15px; margin-bottom: 20px; border-radius: 5px; text-decoration: none; }
        .product-img-mini { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
        .notification-message { padding: 15px; margin: 10px 0; border-radius: 5px; font-weight: bold; text-align: center; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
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
        <h2>📦 Gerenciar Produtos</h2>

        <?php if (!empty($mensagem_sucesso)): ?>
            <div class="notification-message success"><?php echo $mensagem_sucesso; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($mensagem_erro)): ?>
            <div class="notification-message error"><?php echo $mensagem_erro; ?></div>
        <?php endif; ?>

        <a href="./adicionar_produto.php" class="btn-new">
            <i class="fas fa-plus"></i> Adicionar Novo Produto
        </a>

        <table class="product-table">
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
                if ($resultado->num_rows > 0): 
                    while($produto = $resultado->fetch_assoc()): 
                        $id = $produto['id'];
                        $nome = htmlspecialchars($produto['nome']);
                        // Note que o preço já está em formato de ponto no banco, formatamos apenas para exibição
                        $preco = number_format($produto['preco'], 2, ',', '.'); 
                        // O caminho da imagem deve ser a partir do root da loja (ex: /php/admin/ -> ../../imagens/)
                        $imagem_path = '../../' . htmlspecialchars($produto['imagem']); 
                ?>
                <tr>
                    <td><?php echo $id; ?></td>
                    <td><img src="<?php echo $imagem_path; ?>" alt="<?php echo $nome; ?>" class="product-img-mini"></td>
                    <td><?php echo $nome; ?></td>
                    <td>R$ <?php echo $preco; ?></td>
                    <td><?php echo htmlspecialchars($produto['categoria']); ?></td>
                    <td class="action-btns">
                        <a href="./editar_produto.php?id=<?php echo $id; ?>" class="btn-edit"><i class="fas fa-edit"></i> Editar</a>
                        
                        <form action="./deletar_produto.php" method="POST" style="display:inline-block;" onsubmit="return confirm('Tem certeza que deseja DELETAR o produto: <?php echo $nome; ?>? Esta ação não pode ser desfeita.');">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">
                            <button type="submit" class="btn-delete"><i class="fas fa-trash"></i> Excluir</button>
                        </form>
                    </td>
                </tr>
                <?php 
                    endwhile; 
                else: 
                ?>
                <tr>
                    <td colspan="6" style="text-align: center;">Nenhum produto cadastrado.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
    
    <footer>
        <p>&copy;A-Z Vendas Admin.</p>
    </footer>

</body>
</html>