// login.js

document.addEventListener('DOMContentLoaded', () => {
    
    // Seleciona todos os botões de alternância de senha na página
    const toggleButtons = document.querySelectorAll('.toggle-password');

    // Itera sobre cada botão encontrado para adicionar a funcionalidade
    toggleButtons.forEach(button => {
        button.addEventListener('click', () => {
            // 1. Encontra o campo de senha relacionado usando o atributo 'data-target'
            const targetId = button.getAttribute('data-target');
            const passwordInput = document.getElementById(targetId);
            
            // 2. Verifica o tipo atual do campo de input (password ou text)
            if (passwordInput.type === 'password') {
                // Se for 'password', muda para 'text' (visível)
                passwordInput.type = 'text';
                // Muda o ícone para o olho visível (sem risco)
                button.querySelector('i').classList.remove('fa-eye-slash');
                button.querySelector('i').classList.add('fa-eye');
                button.setAttribute('aria-label', 'Ocultar Senha');
                
            } else {
                // Se for 'text', muda para 'password' (invisível)
                passwordInput.type = 'password';
                // Muda o ícone para o olho riscado
                button.querySelector('i').classList.remove('fa-eye');
                button.querySelector('i').classList.add('fa-eye-slash');
                button.setAttribute('aria-label', 'Mostrar Senha');
            }
        });
    });
});