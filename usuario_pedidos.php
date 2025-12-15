<?php
// admin/usuario_pedidos.php

// Inclui a segurança (apenas admin pode acessar) e a conexão
include 'verifica_admin.php'; 
include '../conexao.php'; 

$id_usuario = null;
$usuario_nome = "Usuário Desconhecido"; // Default name

// ==============================================================================
// PARTE 1: VALIDAÇÃO DO ID E BUSCA DO NOME DO USUÁRIO
// ==============================================================================

// 1. Verifica e valida o ID do usuário na URL
$id_usuario = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id_usuario) {
    $_SESSION['mensagem'] = "ID do usuário não especificado ou inválido para ver pedidos.";
    header('Location: controle_usuarios.php');
    exit;
}

// 2. Busca o nome do usuário para exibição
$sql_user = "SELECT nome FROM usuarios WHERE id = ?";
$stmt_user = $conn->prepare($sql_user);
$stmt_user->bind_param("i", $id_usuario);
$stmt_user->execute();
$resultado_user = $stmt_user->get_result();

if ($resultado_user->num_rows === 1) {
    $user = $resultado_user->fetch_assoc();
    $usuario_nome = htmlspecialchars($user['nome']);
} else {
    $_SESSION['mensagem'] = "Usuário ID {$id_usuario} não encontrado no banco de dados.";
    header('Location: controle_usuarios.php');
    $stmt_user->close();
    $conn->close();
    exit;
}
$stmt_user->close();


// ==============================================================================
// PARTE 2: BUSCA DOS PEDIDOS DO USUÁRIO
// ==============================================================================

// Consulta que busca todos os pedidos para este usuário
// NOTE: Assume que a tabela de pedidos se chama 'pedidos' e tem a coluna 'usuario_id'
$sql_pedidos = "SELECT id, data_pedido, valor_total, status 
                FROM pedidos 
                WHERE usuario_id = ? 
                ORDER BY data_pedido DESC"; // Pedidos mais recentes primeiro

$stmt_pedidos = $conn->prepare($sql_pedidos);

if (!$stmt_pedidos) {
    die("Erro na preparação da consulta de pedidos: " . $conn->error);
}

$stmt_pedidos->bind_param("i", $id_usuario);
$stmt_pedidos->execute();
$resultado_pedidos = $stmt_pedidos->get_result();

$stmt_pedidos->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Pedidos de <?php echo $usuario_nome; ?> | Admin A-Z Vendas</title>
    <link rel="stylesheet" href="../../css/dashbord.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="container">
        
        <header>
            <h1>Histórico de Pedidos - <?php echo $usuario_nome; ?> (ID: <?php echo $id_usuario; ?>)</h1>
        </header>

        <section class="admin-links" style="margin-top: 20px;">
            <a href="controle_usuarios.php" class="acao visualizar">Voltar para Controle de Usuários</a>
        </section>

        <h2>Pedidos Efetuados</h2>
        
        <?php if ($resultado_pedidos->num_rows > 0): ?>
            
            <table>
                <thead>
                    <tr>
                        <th>ID Pedido</th>
                        <th>Data</th>
                        <th>Valor Total</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($pedido = $resultado_pedidos->fetch_assoc()): 
                        // Formata a data e o valor
                        $data_formatada = (new DateTime($pedido['data_pedido']))->format('d/m/Y H:i');
                        $valor_formatado = "R$ " . number_format($pedido['valor_total'], 2, ',', '.');
                    ?>
                    <tr>
                        <td><?php echo $pedido['id']; ?></td>
                        <td><?php echo $data_formatada; ?></td>
                        <td><?php echo $valor_formatado; ?></td>
                        <td><?php echo htmlspecialchars($pedido['status']); ?></td>
                        <td>
                            <a href="pedido_detalhes.php?id=<?php echo $pedido['id']; ?>" class="acao visualizar">Ver Detalhes</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

        <?php else: ?>
            <p>Este usuário não possui nenhum pedido registrado.</p>
        <?php endif; ?>

    </div>
</body>
</html>