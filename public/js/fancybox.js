$(document).ready(function() {
    // Inicializa Fancybox
    $('[data-fancybox="gallery"]').fancybox({
        // Opciones de Fancybox
        buttons: [
            "zoom",
            "slideShow",
            "thumbs",
            "close"
        ],
        loop: true, // Permite navegar en bucle
    });
});