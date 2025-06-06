async function exportImagesAsZip() {
    const zip = new JSZip();
    const images = [];

    // Recopilar las imágenes de la tabla
    $('#kt_datatable_example tbody tr').each(function() {
        const imgElement = $(this).find('img');
        const imgSrc = imgElement.attr('src');
        const imgName = imgElement.attr('data-original-filename');

        if (imgSrc) {
            images.push({
                src: imgSrc,
                name: imgName
            });
        }
    });

    // Cargar las imágenes en el ZIP
    for (const image of images) {
        const response = await fetch(image.src);
        const blob = await response.blob();
        zip.file(image.name, blob);
    }

    // Generar el archivo ZIP y descargarlo
    zip.generateAsync({
        type: 'blob'
    }).then(function(content) {
        const zipFileName = 'imagenes.zip';
        const link = document.createElement('a');
        link.href = URL.createObjectURL(content);
        link.download = zipFileName;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
}