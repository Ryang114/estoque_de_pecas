function exibirAviso(event) {
    // 1. Impede o envio real do formulário para o servidor
    event.preventDefault(); 
    
    // 2. Exibe o alerta
    alert("⚠️ Esta área do site está em desenvolvimento. Não é possível enviar mensagens no momento. Agradecemos a compreensão!");
    
    return false; // Garante que o formulário não será enviado
}