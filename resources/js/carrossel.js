
document.addEventListener('DOMContentLoaded', () => {

    const track = document.querySelector('.hero-track');
    const slides = document.querySelectorAll('.hero-slide');

    const nextButton = document.querySelector('.hero-arrow.next');
    const prevButton = document.querySelector('.hero-arrow.prev');

    if (!track || slides.length === 0) return;

    let currentSlide = 0;
    let automaticTimer;

    const totalSlides = slides.length;

    // Atualiza a posição do carrossel
    function updateCarousel() {

        track.style.transform = `translateX(-${currentSlide * 100}%)`;

        slides.forEach((slide, index) => {
            slide.classList.toggle('active', index === currentSlide);
        });

    }

    // Avança para a próxima imagem
    function nextSlide() {

        currentSlide++;

        if (currentSlide >= totalSlides) {
            currentSlide = 0;
        }

        updateCarousel();

    }

    // Volta para a imagem anterior
    function prevSlide() {

        currentSlide--;

        if (currentSlide < 0) {
            currentSlide = totalSlides - 1;
        }

        updateCarousel();

    }

    // Inicia a troca automática
    function startAutomatic() {

        automaticTimer = setInterval(nextSlide, 10000);

    }

    // Interrompe o modo automático
    function stopAutomatic() {

        clearInterval(automaticTimer);

    }

    // Inicializa o carrossel
    updateCarousel();
    startAutomatic();


    // Controle manual: próxima imagem
    nextButton.addEventListener('click', () => {

        stopAutomatic();
        nextSlide();

    });


    // Controle manual: imagem anterior
    prevButton.addEventListener('click', () => {

        stopAutomatic();
        prevSlide();

    });

});
