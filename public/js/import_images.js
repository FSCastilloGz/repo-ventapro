// Validación al enviar el formulario
document.getElementById("importImagesForm").addEventListener("submit", function (event) {
        const files = document.getElementById("images").files;
        const maxFileSize = 2 * 1024 * 1024; // 2 MB
        const validFileNamePattern = /^[a-zA-Z0-9\s\.]+$/; // Solo letras, números, espacios y puntos
        let valid = true;
        let errorMessage = "";

        // Limpiar mensajes de error anteriores
        const errorMessagesDiv = document.getElementById("errorMessages");
        errorMessagesDiv.innerHTML = "";

        for (let i = 0; i < files.length; i++) {
            const file = files[i];

            // Validar tamaño del archivo
            if (file.size > maxFileSize) {
                valid = false;
                errorMessage += `El archivo ${file.name} excede el tamaño máximo de 2 MB.<br>`;
            }

            // Validar nombre del archivo
            if (!validFileNamePattern.test(file.name)) {
                valid = false;
                errorMessage += `El archivo ${file.name} contiene caracteres no permitidos.<br>`;
            }

            // Validar tipo de archivo
            if (!file.type.startsWith("image/")) {
                valid = false;
                errorMessage += `El archivo ${file.name} no es una imagen válida.<br>`;
            }
        }

        if (!valid) {
            event.preventDefault(); // Evitar el envío del formulario
            errorMessagesDiv.innerHTML = errorMessage; // Mostrar los mensajes de error
        }
    });

document
    .getElementById("clearImagesButton")
    .addEventListener("click", function () {
        document.getElementById("images").value = ""; // Limpiar el campo de entrada de archivos
        document.getElementById("errorMessages").innerHTML = ""; // Limpiar los mensajes de error
    });

// Limpiar los inputs cuando se cierra el modal
$("#importImagesModal").on("hidden.bs.modal", function () {
    document.getElementById("importImagesForm").reset(); // Restablecer el formulario
    document.getElementById("errorMessages").innerHTML = ""; // Limpiar los mensajes de error
});
