<?php
// admin/pecas_cadastro.php
include 'verifica_admin.php'; // Proteção de Acesso
include '../conexao.php'; // Caminho ajustado para a conexão

// Seu código original de CRUD de Peças continua aqui...
// ... (e como você manteve a tabela 'pecas', não precisa mudar as queries!)
?>
<!DOCTYPE html>
<?php
// Incluir o ficheiro de conexão
include 'conexao.php'; 

// 1. Verificar se o ID da peça foi passado na URL (método GET)
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_peca = (int)$_GET['id'];
} else {
    header("Location: index.php?mensagem=" . urlencode("ID da peça não especificado para visualização."));
    if (isset($conn)) $conn->close();
    exit;
}

// 2. Buscar a peça no banco de dados (Usando Prepared Statement por segurança)
$sql_selecionar = "SELECT id, nome, modelo, fabricante, preco FROM pecas WHERE id = ?";
$stmt_select = $conn->prepare($sql_selecionar);
$stmt_select->bind_param("i", $id_peca);
$stmt_select->execute();
$resultado = $stmt_select->get_result();

// 3. Verificar se a peça existe
if ($resultado->num_rows === 1) {
    $peca = $resultado->fetch_assoc();
    $preco_formatado = "R$ " . number_format($peca['preco'], 2, ',', '.'); 
} else {
    header("Location: index.php?mensagem=" . urlencode("Peça não encontrada no banco de dados."));
    $stmt_select->close();
    $conn->close();
    exit;
}

$stmt_select->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Visualizar Peça ID: <?php echo $id_peca; ?></title>
</head>
<body>

    <h1>Detalhes da Peça (ID: <?php echo $peca['id']; ?>)</h1>
    
    <div class="detalhe">
        <strong>Nome:</strong> <?php echo htmlspecialchars($peca['nome']); ?>
    </div>
    
    <div class="detalhe">
        <strong>Modelo:</strong> <?php echo htmlspecialchars($peca['modelo']); ?>
    </div>
    
    <div class="detalhe">
        <strong>Fabricante:</strong> <?php echo htmlspecialchars($peca['fabricante']); ?>
    </div>
    
    <div class="detalhe">
        <strong>Preço:</strong> <?php echo $preco_formatado; ?>
    </div>
    
    <p class="acoes">
        <a href="index.php">Voltar para a Listagem Principal</a>
    </p>

</body>
</html>