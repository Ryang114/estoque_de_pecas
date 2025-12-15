<?php
// admin/verifica_admin.php

// Iniciar ou retomar a sessão SOMENTE SE NÃO HOUVER UMA ATIVA.
// Isso elimina o Notice: session_start(): Ignoring session_start()
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar se o usuário está logado E se o perfil é 'admin'
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true || ($_SESSION['perfil'] ?? '') !== 'admin') {
    
    // Configura uma mensagem de erro na sessão
    $_SESSION['erro'] = "Acesso negado. Você não tem permissão de administrador.";
    
    // Redireciona para a página de login (o caminho '..' volta uma pasta)
    header('Location: ../login.php'); 
    exit; 
}

// Se o script continuar a execução, o usuário é um administrador logado.
?>