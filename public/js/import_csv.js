document.getElementById('importCSVForm').addEventListener('submit', function(event) {
    const fileInput = document.getElementById('csvs');
    const file = fileInput.files[0];
    const maxSize = 2 * 1024 * 1024; // 2 MB in bytes
    const allowedExtensions = /(\.csv)$/i;

    // Clear previous error messages
    document.getElementById('errorCSV').innerHTML = '';

    // Validate file
    if (!file) {
        event.preventDefault(); // Prevent form submission
        document.getElementById('errorCSV').innerHTML = 'Por favors, seleccione un archivo.';
        return;
    }

    // Check file size
    if (file.size > maxSize) {
        event.preventDefault(); // Prevent form submission
        document.getElementById('errorCSV').innerHTML = 'El archivo no debe exceder los 2 MB.';
        return;
    }

    // Check file type
    if (!allowedExtensions.exec(file.name)) {
        event.preventDefault(); // Prevent form submission
        document.getElementById('errorCSV').innerHTML =
            'El archivo debe ser un archivo CSV (.csv).';
        return;
    }
    
});

// Evento para el botón de eliminación de selección
document.getElementById('clearCSVButton').addEventListener('click', function() {
    document.getElementById('csvs').value = ''; // Limpiar el campo de entrada de archivos
    document.getElementById('errorCSV').innerHTML = ''; // Limpiar los mensajes de error
});

// Limpiar los inputs cuando se cierra el modal
$("#importCSVModal").on("hidden.bs.modal", function () {
    document.getElementById("importCSVForm").reset(); // Restablecer el formulario
    document.getElementById("errorCSV").innerHTML = ""; // Limpiar los mensajes de error
});