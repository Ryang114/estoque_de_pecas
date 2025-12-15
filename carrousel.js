// /java script/carrousel.js

document.addEventListener('DOMContentLoaded', () => {
    
    // Seleciona os elementos principais
    const track = document.querySelector('.carousel-track');
    const slides = Array.from(document.querySelectorAll('.carousel-slide'));
    const nextButton = document.querySelector('.carousel-button.next');
    const prevButton = document.querySelector('.carousel-button.prev');

    // Interrompe se os elementos não existirem (por exemplo, em outra página)
    if (!track || slides.length === 0 || !nextButton || !prevButton) return; 

    let currentSlideIndex = 0;
    
    // Função para determinar quantos slides mostrar com base na largura da tela
    const determineSlidesPerView = () => {
        const width = window.innerWidth;
        if (width <= 600) {
            return 1;
        } else if (width <= 850) {
            return 2;
        } else if (width <= 1200) {
            return 3;
        } else {
            return 4; // Padrão
        }
    };

    // Função principal para mover o carrossel e atualizar o estado dos botões
    const updateCarouselPosition = () => {
        const slidesPerView = determineSlidesPerView(); 
        
        // 1. Garante que o índice não está fora dos limites visíveis
        const maxIndex = slides.length - slidesPerView;
        currentSlideIndex = Math.min(currentSlideIndex, maxIndex);
        currentSlideIndex = Math.max(currentSlideIndex, 0);

        // 2. Calcula a largura total para a translação
        const slideWidth = slides[0] ? slides[0].offsetWidth : 0; 
        const amountToMove = currentSlideIndex * slideWidth;
        
        // 3. Move a trilha de slides
        track.style.transform = `translateX(-${amountToMove}px)`;
        
        // 4. Atualiza o estado dos botões (habilitado/desabilitado)
        prevButton.disabled = currentSlideIndex === 0;
        nextButton.disabled = currentSlideIndex >= maxIndex;
    };

    // --- Listeners de Eventos ---

    // Move para o próximo slide
    nextButton.addEventListener('click', () => {
        const slidesPerView = determineSlidesPerView();
        currentSlideIndex = Math.min(currentSlideIndex + 1, slides.length - slidesPerView);
        updateCarouselPosition();
    });

    // Move para o slide anterior
    prevButton.addEventListener('click', () => {
        currentSlideIndex = Math.max(currentSlideIndex - 1, 0);
        updateCarouselPosition();
    });

    // Reajusta o carrossel quando o usuário redimensiona a janela
    window.addEventListener('resize', updateCarouselPosition);

    // Executa na carga da página para definir a posição e o estado inicial dos botões
    updateCarouselPosition();
});