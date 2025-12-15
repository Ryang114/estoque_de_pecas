<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário - A-Z Vendas</title>
    <link rel="stylesheet" href="../css/cadastro_usuario.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"> 
</head>
<body>
    <?php
// Este bloco deve vir antes de qualquer saída de HTML
session_start();
// Exibe mensagem de erro
if (isset($_SESSION['msg'])) {
    echo '<p style="color: red; background-color: #ffdddd; border: 1px solid red; padding: 10px; text-align: center; font-weight: bold; margin: 10px;">' . $_SESSION['msg'] . '</p>';
    unset($_SESSION['msg']);
}
// Mensagem de sucesso (embora o sucesso redirecione para login.php)
if (isset($_SESSION['msg_sucesso'])) {
    echo '<p style="color: green; background-color: #ddffdd; border: 1px solid green; padding: 10px; text-align: center; font-weight: bold; margin: 10px;">' . $_SESSION['msg_sucesso'] . '</p>';
    unset($_SESSION['msg_sucesso']);
}
?>
    
    <!-- Cabeçalho da página -->
   
    <!-- Menu de navegação -->
    <nav class="menu">
        <a href="../index.php">Home</a> | 
        <a href="../php/produtos.php">Produtos</a> | 
        <a href="../php/contato.php">Contato</a> 
    </nav>
    <!-- Conteúdo principal -->
    <main class="container">
        <h1>Cadastro usuario</h1>
        
        <!-- Formulário de cadastro -->
        <form id="form-cadastro" method="POST" action="processa_cadastro.php">
            
            <!-- Campo de nome completo -->
            <label for="nome">Nome Completo:</label>
            <input type="text" id="nome" name="nome" required>

            <!-- Campo de data de nascimento -->
            <label for="data_nascimento">Data de Nascimento:</label>
            <input type="date" id="data_nascimento" name="data_nascimento" required>

            <label for="email">E-mail:</label>
            <input type="email" id="email" name="email" required placeholder="seu.email@exemplo.com">

            <!-- Campo de telefone -->
            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" class="telefone" required placeholder="(99) 99999-9999">


           <!-- Campo de CEP -->
           <label for="cep">CEP:</label>
           <div class="cep-group">
           <input type="text" id="cep" name="cep" class="cep" required placeholder="99999-999" maxlength="9">
          <button type="button" id="btn-buscar-cep" class="btn-buscar">Buscar</button>
          </div>

            <!-- Campo de endereço (rua/avenida) -->
            <label for="endereco">Rua/Avenida:</label>
            <input type="text" id="endereco" name="endereco" readonly> 
            
            <!-- Campo de bairro -->
            <label for="bairro">Bairro:</label>
            <input type="text" id="bairro" name="bairro" readonly> 
            
            <!-- Campo de cidade -->
            <label for="cidade">Cidade:</label>
            <input type="text" id="cidade" name="cidade" readonly> 
            
            <!-- Campo de estado (UF) -->
            <label for="uf">Estado (UF):</label>
            <input type="text" id="uf" name="uf" readonly maxlength="2">

            <!-- Campo de número da casa (opcional) -->
            <label for="numero">Número da Casa (Opcional):</label>
            <input type="text" id="numero" name="numero">

         <!-- Campo de senha -->
         <label for="senha">Senha:</label>
        <div class="input-password-group">
        <input type="password" id="senha" name="senha" required>
        <button type="button" class="toggle-password" data-target="senha" aria-label="Mostrar/Ocultar Senha">
        <i class="fas fa-eye"></i> </button>
       </div>

     <!-- Campo de confirmação de senha -->
     <label for="confirmar_senha">Confirmação de Senha:</label>
     <div class="input-password-group">
    <input type="password" id="confirmar_senha" name="confirmar_senha" required>
    <button type="button" class="toggle-password" data-target="confirmar_senha" aria-label="Mostrar/Ocultar Confirmação de Senha">
    <i class="fas fa-eye"></i> </button>
   </div>
            
    <!-- Botão de envio do formulário -->
    <input type="submit" value="Finalizar Cadastro">
    </form>

    </main>

    <!-- Rodapé da página -->
    <footer>
        &copy; A-Z Venda e revenda de peças de eletronicos. Todos os direitos reservados.
    </footer>   
      <!-- Scripts JavaScript -->
      <script src="../java script/darkmode.js"></script>
      <script src="../java script/viacep.js"></script> 
    </body>
</html>