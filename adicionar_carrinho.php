<?php
// É CRUCIAL que session_start() seja a primeira coisa executada!
session_start();
require 'conexao.php';

// =========================================================
// BLOCO DE SEGURANÇA: VERIFICAÇÃO DE LOGIN
// Se o usuário NÃO estiver logado, ele é BLOQUEADO e REDIRECIONADO.
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    
    // 1. Configura a mensagem de aviso que será exibida em login.php
    $_SESSION['aviso_login'] = "Você precisa estar logado para adicionar produtos ao carrinho.";
    
    // 2. Salva a URL para redirecionar de volta após o login
    // Usamos HTTP_REFERER para voltar à página de produto de onde veio.
    $_SESSION['redirect_to'] = $_SERVER['HTTP_REFERER'] ?? 'index.php'; 
    
    // 3. Redireciona para a página de login
    // Se o seu arquivo login.php estiver em uma pasta diferente, ajuste o caminho aqui (ex: '..login.php')
    header('Location: login.php');
    exit; // Termina o script imediatamente.
}
// =========================================================

// O CÓDIGO SÓ CHEGA A PARTIR DAQUI SE O USUÁRIO ESTIVER LOGADO.

// Verifica se o ID do produto foi passado na URL
$id_produto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

// 1. Validação do ID do Produto
if (!$id_produto) {
    $_SESSION['erro'] = "ID de produto inválido.";
    header('Location: categorias.php');
    exit;
}

// 2. Busca os dados do produto no banco de dados
$sql = "SELECT id, nome, preco, imagem FROM produtos WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Erro na preparação da consulta: " . $conn->error);
}

$stmt->bind_param("i", $id_produto);
$stmt->execute();
$resultado = $stmt->get_result();
$produto = $resultado->fetch_assoc();

$stmt->close();
$conn->close();

// 3. Verifica se o produto foi encontrado
if (!$produto) {
    $_SESSION['erro'] = "O produto selecionado não foi encontrado.";
    header('Location: categorias.php');
    exit;
}

// 4. Inicializa o carrinho se ele não existir na sessão
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// 5. Adiciona ou atualiza o produto no carrinho
// A chave do array é o ID do produto para facilitar a verificação
if (array_key_exists($id_produto, $_SESSION['carrinho'])) {
    // O produto já está no carrinho: incrementa a quantidade
    $_SESSION['carrinho'][$id_produto]['quantidade']++;
    $_SESSION['sucesso'] = "Mais uma unidade de **{$produto['nome']}** adicionada ao carrinho!";
} else {
    // O produto não está no carrinho: adiciona-o com quantidade 1
    $_SESSION['carrinho'][$id_produto] = [
        'id'         => $produto['id'],
        'nome'       => $produto['nome'],
        'preco'      => $produto['preco'],
        'imagem'     => $produto['imagem'],
        'quantidade' => 1
    ];
    $_SESSION['sucesso'] = "O produto **{$produto['nome']}** foi adicionado ao carrinho!";
}

// 6. Redirecionamento de Sucesso
// Redireciona o usuário de volta para a página de onde ele veio ou para a página do carrinho
if (isset($_SERVER['HTTP_REFERER']) && !empty($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'carrinho.php') === false) {
    // Se veio de outra página (não o carrinho), volta para lá
    header('Location: ' . $_SERVER['HTTP_REFERER']);
} else {
    // Caso contrário, vai para a página do carrinho
    header('Location: carrinho.php');
}
exit;
?>