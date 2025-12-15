<?php

// Configurações do Banco de Dados (Padrão do XAMPP)
$servidor = "localhost"; // Onde o MySQL está a correr
$usuario = "root";     // Usuário padrão do XAMPP (sem senha)
$senha = "";           // Senha padrão do XAMPP (geralmente vazia)
$banco = "estoque_de_pecas"; // Nome do banco de dados que criamos

// 1. Criar a conexão com o MySQL
// Usaremos a extensão MySQLi (melhor para iniciantes)
$conn = new mysqli($servidor, $usuario, $senha, $banco);

// 2. Verificar a conexão
if ($conn->connect_error) {
    // Se houver um erro, o script para e mostra a mensagem de erro
    die("Erro na conexão com o banco de dados: " . $conn->connect_error);
}

// Se chegou até aqui, a conexão foi estabelecida com sucesso!

?>