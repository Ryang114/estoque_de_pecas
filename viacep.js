document.addEventListener('DOMContentLoaded', () => {

    // =========================================================
    // 1. SELEÇÃO DOS ELEMENTOS DO FORMULÁRIO
    // =========================================================
    const cepInput = document.getElementById('cep');
    const enderecoInput = document.getElementById('endereco');
    const bairroInput = document.getElementById('bairro');
    const cidadeInput = document.getElementById('cidade');
    const ufInput = document.getElementById('uf');
    const btnBuscarCep = document.getElementById('btn-buscar-cep');
    const toggleButtons = document.querySelectorAll('.toggle-password');


    // =========================================================
    // 2. FUNÇÕES PARA BUSCA DE CEP (ViaCEP)
    // =========================================================
    
    /**
     * Limpa os campos de endereço.
     */
    const limpaCamposEndereco = () => {
        if (enderecoInput) enderecoInput.value = "";
        if (bairroInput) bairroInput.value = "";
        if (cidadeInput) cidadeInput.value = "";
        if (ufInput) ufInput.value = "";
    }

    /**
     * Preenche os campos de endereço com os dados retornados pelo ViaCEP.
     * @param {object} dados - Objeto JSON com os dados do endereço.
     */
    const preencheCampos = (dados) => {
        if (!("erro" in dados)) {
            // Preenche os campos com os dados da API
            enderecoInput.value = dados.logradouro || "";
            bairroInput.value = dados.bairro || "";
            cidadeInput.value = dados.localidade || "";
            ufInput.value = dados.uf || "";
        } else {
            // CEP não encontrado
            limpaCamposEndereco();
            alert("CEP não encontrado. Por favor, verifique o número digitado.");
        }
    }

    /**
     * Busca o endereço na API do ViaCEP.
     */
    const buscarCep = async () => {
        if (!cepInput) return;
        
        // Limpa e formata o CEP (remove caracteres não numéricos)
        const cep = cepInput.value.replace(/\D/g, '');

        // Verifica se o CEP tem exatamente 8 dígitos
        if (cep.length != 8) {
            limpaCamposEndereco();
            alert("O CEP deve conter 8 dígitos.");
            return;
        }

        const url = `https://viacep.com.br/ws/${cep}/json/`;

        try {
            const response = await fetch(url);
            const dados = await response.json();
            preencheCampos(dados);
        } catch (error) {
            console.error("Erro ao buscar CEP:", error);
            limpaCamposEndereco();
            alert("Ocorreu um erro na conexão. Tente novamente.");
        }
    }

    // =========================================================
    // 3. ADIÇÃO DE EVENTOS
    // =========================================================

    // Evento para o botão Buscar CEP
    if (btnBuscarCep) {
        btnBuscarCep.addEventListener('click', buscarCep);
    }

    // Evento para os botões Mostrar/Ocultar Senha
    toggleButtons.forEach(button => {
        button.addEventListener('click', (event) => {
            // 1. Pega o ID do campo de senha (data-target)
            const targetId = event.currentTarget.getAttribute('data-target');
            const passwordInput = document.getElementById(targetId);
            
            // 2. Pega o ícone
            const icon = event.currentTarget.querySelector('i');

            // 3. Alterna o tipo do input e o ícone
            if (passwordInput.type === 'password') {
                // Senha OCULTA -> Vai MOSTRAR
                passwordInput.type = 'text';
                // Ícone passa para OLHO RISCADO (indicando que está visível e o clique irá ocultar)
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash'); 
                event.currentTarget.setAttribute('aria-label', 'Ocultar Senha');
            } else {
                // Senha VISÍVEL -> Vai OCULTAR
                passwordInput.type = 'password';
                // Ícone passa para OLHO ABERTO (indicando que está oculta e o clique irá mostrar)
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye'); 
                event.currentTarget.setAttribute('aria-label', 'Mostrar Senha');
            }
        });
    });
});
// viacep.js (Adicionar ao final do bloco DOMContentLoaded)

// ... [Código anterior do ViaCEP] ...

// 3. ADIÇÃO DA VALIDAÇÃO DE SENHA
const formCadastro = document.getElementById('form-cadastro');
const senhaInput = document.getElementById('senha');
const confirmarSenhaInput = document.getElementById('confirmar_senha');


if (formCadastro && senhaInput && confirmarSenhaInput) {
    formCadastro.addEventListener('submit', function(e) {
        // Remove espaços em branco do início/fim para garantir a comparação
        const senha = senhaInput.value.trim();
        const confirmarSenha = confirmarSenhaInput.value.trim();

        if (senha !== confirmarSenha) {
            e.preventDefault(); // IMPEDE O ENVIO DO FORMULÁRIO
            
            // Alerta visual de erro
            alert("Erro no cadastro: A Senha e a Confirmação de Senha não coincidem!");

            // Opcional: Estilizar os campos de erro e focar no primeiro
            senhaInput.classList.add('input-error');
            confirmarSenhaInput.classList.add('input-error');
            senhaInput.focus();

            return false;
        }

        // Se as senhas coincidem, o formulário é enviado normalmente.
    });

    // Opcional: Remover o estado de erro quando o usuário começar a digitar novamente
    const removeError = (event) => {
        event.target.classList.remove('input-error');
    };

    senhaInput.addEventListener('input', removeError);
    confirmarSenhaInput.addEventListener('input', removeError);
}

// ... [Fim do código DOMContentLoaded] ...