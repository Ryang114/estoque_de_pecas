document.addEventListener('DOMContentLoaded', () => {
    // 1. Seleciona o botão de alternância de tema e o corpo do documento
    const themeToggle = document.getElementById('theme-toggle');
    const body = document.body;
    
    // Se o botão não existir (o que não deve acontecer se você usar o header.php), pare.
    if (!themeToggle) return;

    const themeIcon = themeToggle.querySelector('i');
    const themeText = themeToggle.querySelector('span');

    // Constantes
    const DARK_MODE_CLASS = 'dark-mode';
    const ICON_SUN = 'fas fa-sun';
    const ICON_MOON = 'fas fa-moon';
    const TEXT_LIGHT = 'Modo Claro';
    const TEXT_DARK = 'Modo Escuro';

    /**
     * Aplica o tema (dark ou light) ao corpo e atualiza os elementos visuais.
     * @param {string} theme - 'dark' ou 'light'.
     */
    function applyTheme(theme) {
        if (theme === 'dark') {
            body.classList.add(DARK_MODE_CLASS);
            if (themeIcon) themeIcon.className = ICON_MOON;
            if (themeText) themeText.textContent = TEXT_DARK;
            localStorage.setItem('theme', 'dark');
        } else {
            body.classList.remove(DARK_MODE_CLASS);
            if (themeIcon) themeIcon.className = ICON_SUN;
            if (themeText) themeText.textContent = TEXT_LIGHT;
            localStorage.setItem('theme', 'light');
        }
    }

    /**
     * Alterna o tema de claro para escuro ou vice-versa.
     */
    function toggleTheme() {
        const isDark = body.classList.contains(DARK_MODE_CLASS);
        const newTheme = isDark ? 'light' : 'dark';
        applyTheme(newTheme);
    }

    // 2. Lógica de Inicialização Otimizada para Persistência
    
    // Carrega o tema salvo no navegador
    const savedTheme = localStorage.getItem('theme');
    // Verifica a preferência do sistema operacional
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    
    // Se houver um tema salvo, use-o
    if (savedTheme) {
        applyTheme(savedTheme);
    } 
    // Se não houver tema salvo, use a preferência do sistema
    else if (prefersDark) {
        applyTheme('dark');
    }
    // Caso contrário, usa o modo 'light' como padrão de inicialização (já definido no HTML padrão)
    else {
        applyTheme('light'); 
    }
    
    // 3. Adiciona o listener de evento ao botão
    themeToggle.addEventListener('click', toggleTheme);

    // 4. Opcional: Monitora mudanças na preferência do sistema em tempo real
    window.matchMedia('(prefers-color-scheme: dark)').addListener((e) => {
        // Apenas alterna se o usuário nunca tiver salvo uma preferência manualmente
        if (!localStorage.getItem('theme')) {
            applyTheme(e.matches ? 'dark' : 'light');
        }
    });

});