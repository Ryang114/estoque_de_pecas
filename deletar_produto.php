<?php
// Inclui a segurança e a conexão
include 'verifica_admin.php'; 
include '../conexao.php'; 

// 1. Verificar se o ID do produto foi passado via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']) && !empty($_POST['id'])) {
    
    // Filtra e armazena o ID
    $id_produto = filter_var($_POST['id'], FILTER_VALIDATE_INT);

    if ($id_produto === false) {
        $_SESSION['erro'] = "ID de produto inválido para exclusão.";
        header('Location: gerenciar_produtos.php');
        exit;
    }
    
    // 2. Query SQL para exclusão na tabela 'produtos'
    $sql_excluir = "DELETE FROM produtos WHERE id = ?";
    
    // 3. Preparar e executar a query (usando Prepared Statement)
    $stmt = $conn->prepare($sql_excluir);
    
    if (!$stmt) {
        $_SESSION['erro'] = "Erro na preparação da exclusão: " . $conn->error;
        header('Location: gerenciar_produtos.php');
        exit;
    }

    $stmt->bind_param("i", $id_produto);
    
    if ($stmt->execute()) {
        // Exclusão bem-sucedida
        $_SESSION['sucesso'] = "Produto ID {$id_produto} excluído com sucesso!";
    } else {
        // Erro na exclusão
        $_SESSION['erro'] = "Erro ao excluir produto: " . $stmt->error;
    }
    
    $stmt->close(); 
    
} else {
    // Caso o ID não tenha sido passado
    $_SESSION['erro'] = "Requisição inválida. ID do produto não especificado.";
}

$conn->close();

// Redirecionar de volta para a lista
header('Location: gerenciar_produtos.php');
exit;
?>