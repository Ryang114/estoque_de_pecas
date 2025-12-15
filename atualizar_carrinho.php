<?php
session_start();

// 1. Captura e valida as entradas (ID do produto e Ação)
$id_produto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$acao = filter_input(INPUT_GET, 'acao', FILTER_SANITIZE_STRING); // 'aumentar', 'diminuir', 'remover'

// 2. Garante que o ID e a Ação são válidos
if (!$id_produto || empty($acao)) {
    $_SESSION['erro'] = "Ação ou ID de produto inválido.";
    header('Location: carrinho.php');
    exit;
}

// 3. Garante que o carrinho existe na sessão
if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
    $_SESSION['erro'] = "Seu carrinho está vazio.";
    header('Location: carrinho.php');
    exit;
}

// 4. Verifica se o produto a ser alterado está no carrinho
if (!array_key_exists($id_produto, $_SESSION['carrinho'])) {
    $_SESSION['erro'] = "O produto não está no seu carrinho.";
    header('Location: carrinho.php');
    exit;
}

// Captura o nome para usar nas mensagens de sucesso/erro
$nome_produto = $_SESSION['carrinho'][$id_produto]['nome'];

// 5. Processa a Ação
switch ($acao) {
    case 'aumentar':
        // Aumenta a quantidade em 1
        $_SESSION['carrinho'][$id_produto]['quantidade']++;
        $_SESSION['sucesso'] = "A quantidade de **{$nome_produto}** foi aumentada para **{$_SESSION['carrinho'][$id_produto]['quantidade']}**.";
        break;

    case 'diminuir':
        // Diminui a quantidade em 1
        $_SESSION['carrinho'][$id_produto]['quantidade']--;

        // Se a quantidade chegar a 0 ou menos, remove o item
        if ($_SESSION['carrinho'][$id_produto]['quantidade'] <= 0) {
            unset($_SESSION['carrinho'][$id_produto]);
            $_SESSION['sucesso'] = "O item **{$nome_produto}** foi removido do carrinho.";
        } else {
            $_SESSION['sucesso'] = "A quantidade de **{$nome_produto}** foi reduzida para **{$_SESSION['carrinho'][$id_produto]['quantidade']}**.";
        }
        break;

    case 'remover':
        // Remove o item completamente, independentemente da quantidade
        unset($_SESSION['carrinho'][$id_produto]);
        $_SESSION['sucesso'] = "O item **{$nome_produto}** foi removido do carrinho.";
        break;

    default:
        $_SESSION['erro'] = "Ação desconhecida.";
        break;
}

// 6. Redirecionamento Final
// Redireciona o usuário para a página do carrinho para ver o resultado da mudança
header('Location: carrinho.php');
exit;
?>