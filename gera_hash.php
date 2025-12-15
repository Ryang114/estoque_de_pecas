<?php
// Troque "sua_nova_senha_admin" pela senha que você vai usar: Ryan@Admin123!
$minha_senha_secreta = "Ryan@Admin123!"; 

// Gera o hash seguro
$hash_seguro = password_hash($minha_senha_secreta, PASSWORD_DEFAULT);

echo "<h1>Hash Gerado (Copie este código):</h1>";
echo "<textarea rows='3' cols='60'>" . $hash_seguro . "</textarea>";
?>