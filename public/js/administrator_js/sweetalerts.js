
"use strict";


var KTSuccessGeneral = (function() {
    return {
        init: function() {
            Swal.fire({
                text: Success,
                icon: "success",
                buttonsStyling: false,
                confirmButtonText: "¡Ok lo tengo!",
                customClass: {
                    confirmButton: "btn btn-primary",
                },
            });
        },
    };
})();
var KTErrorGeneral = (function() {
    return {
        init: function() {
            Swal.fire({
                text: Errors,
                icon: "error",
                buttonsStyling: false,
                confirmButtonText: "¡Ok lo tengo!",
                customClass: {
                    confirmButton: "btn btn-primary",
                },
            });
        },
    };
})();

document.addEventListener("DOMContentLoaded", function() {
    if (Success) {
        KTSuccessGeneral.init();
    } 
    else if (Errors) {
        KTErrorGeneral.init();
    } 
});
