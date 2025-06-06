"use strict";
var KTSuccessGeneral = (function () {
    return {
        init: function () {
            Swal.fire({
                text: "Nos alegra tenerte de vuelta, esperamos que tengas un excelente día gestionando el sistema.",
                icon: "success",
                buttonsStyling: false,
                confirmButtonText: "¡Gracias, empecemos!",
                customClass: {
                    confirmButton: "btn btn-success",
                },
            });
        },
    };
})();

document.addEventListener("DOMContentLoaded", function () {
    if (notification === "success") {
        KTSuccessGeneral.init();
    }
});
