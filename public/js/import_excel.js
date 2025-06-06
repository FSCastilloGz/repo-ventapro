document.getElementById('importExcelForm').addEventListener('submit', function(event) {
    const fileInput = document.getElementById('excels');
    const file = fileInput.files[0];
    const maxSize = 2 * 1024 * 1024; // 2 MB in bytes
    const allowedExtensions = /(\.xls|\.xlsx)$/i;

    // Clear previous error messages
    document.getElementById('errorExcel').innerHTML = '';

    // Validate file
    if (!file) {
        event.preventDefault(); // Prevent form submission
        document.getElementById('errorExcel').innerHTML = 'Por favor, seleccione un archivo.';
        return;
    }

    // Check file size
    if (file.size > maxSize) {
        event.preventDefault(); // Prevent form submission
        document.getElementById('errorExcel').innerHTML = 'El archivo no debe exceder los 2 MB.';
        return;
    }

    // Check file type
    if (!allowedExtensions.exec(file.name)) {
        event.preventDefault(); // Prevent form submission
        document.getElementById('errorExcel').innerHTML =
            'El archivo debe ser un archivo Excel (.xls o .xlsx).';
        return;
    }
    
});

// Evento para el botón de eliminación de selección
document.getElementById('clearExcelButton').addEventListener('click', function() {
    document.getElementById('excels').value = ''; // Limpiar el campo de entrada de archivos
    document.getElementById('errorExcel').innerHTML = ''; // Limpiar los mensajes de error
});

// Limpiar los inputs cuando se cierra el modal
$("#importExcelModal").on("hidden.bs.modal", function () {
    document.getElementById("importExcelForm").reset(); // Restablecer el formulario
    document.getElementById("errorExcel").innerHTML = ""; // Limpiar los mensajes de error
});