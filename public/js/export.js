"use strict";

// Class definition
var KTDatatablesExample = (function () {
    // Shared variables
    var table;
    var datatable;

    // Private functions
    var initDatatable = function () {
        // Set date data order
        const tableRows = table.querySelectorAll("tbody tr");

        // tableRows.forEach((row) => {
        //     const dateRow = row.querySelectorAll("td");
        //     const realDate = moment(
        //         dateRow[3].innerHTML,
        //         "DD MMM YYYY, LT"
        //     ).format(); // select date from 4th column in table
        //     dateRow[3].setAttribute("data-order", realDate);
        // });

        // Init datatable --- more info on datatables: https://datatables.net/manual/
        datatable = $(table).DataTable({
            info: false,
            order: [],
            pageLength: 10,
        });
    };

    // Hook export buttons
    var exportButtons = () => {
        const documentTitle = "Reporte";
        var buttons = new $.fn.dataTable.Buttons(table, {
            buttons: [
                {
                    extend: "copyHtml5",
                    title: documentTitle,
                },
                {
                    extend: "excelHtml5",
                    title: documentTitle,
                    exportOptions: {
                        columns: ":not(:last-child)",
                        format: {
                            body: function (data, row, column, node) {
                                if (column === 0) {
                                    const fullPath = node
                                        .querySelector("img")
                                        .getAttribute("data-original-filename");
                                    const fileName = fullPath.split("/").pop();
                                    return fileName;
                                }
                                return data;
                            },
                        },
                    },
                    customize: function (xlsx) {
                        var sheet = xlsx.xl.worksheets["Reporte.xml"];

                        // Centrar el título (suponiendo que el título está en la celda A1)
                        $('row c[r="A1"]', sheet).attr("s", "1"); // Cambia '1' por el ID del estilo que centra el texto

                        // Hacer que los encabezados estén en negrita (suponiendo que están en la fila 2)
                        $("row:nth-child(2) c", sheet).attr("s", "2"); // Cambia '2' por el ID del estilo que aplica negrita

                        // Si necesitas asegurarte de que el estilo '1' y '2' estén definidos en styles.xml
                    },
                },
                {
                    extend: "csvHtml5",
                    title: documentTitle,
                    exportOptions: {
                        columns: ":not(:last-child)",
                        format: {
                            body: function (data, row, column, node) {
                                if (column === 0) {
                                    const fullPath = node
                                        .querySelector("img")
                                        .getAttribute("data-original-filename");
                                    const fileName = fullPath.split("/").pop();
                                    return fileName;
                                }
                                return data;
                            },
                        },
                    },
                },
                {
                    extend: "pdfHtml5",
                    title: documentTitle,
                    orientation: "landscape",   
                    customize: function (doc) {
                        // Estilo del título
                        doc.styles.title = {
                            alignment: "center",
                            fontSize: 15,
                        };

                        // Estilo del encabezado de la tabla
                        doc.styles.tableHeader = {
                            bold: !0,
                            fontSize: 11,
                            color: "white",
                            fillColor: "#2d4154",
                            alignment: "center",
                        };

                        // Estilo para filas pares
                        doc.styles.tableBodyEven = {};

                        // Estilo para filas impares
                        doc.styles.tableBodyOdd = {
                            fillColor: "#f3f3f3",
                            alignment: "center",
                        };

                        // Estilo de bordes (si es necesario)
                        doc.styles.table = {
                            lineColor: "#ddd", // Color de borde suave
                            lineWidth: 0.5,
                        };

                        // Centrando datos
                        doc.content[1].table.body.forEach(function (row) {
                            row.forEach(function (cell) {
                                cell.alignment = "center";
                            });
                        });
                    },
                    exportOptions: {
                        columns: ":not(:last-child)",
                        format: {
                            body: function (data, row, column, node) {
                                if (column === 0) {
                                    const fullPath = node
                                        .querySelector("img")
                                        .getAttribute("data-original-filename");
                                    const fileName = fullPath.split("/").pop();
                                    return fileName;
                                }
                                return data;
                            },
                        },
                    },
                },
            ],
        })
            .container()
            .appendTo($("#kt_datatable_example_buttons"));

        // Hook dropdown menu click event to datatable export buttons
        const exportButtons = document.querySelectorAll(
            "#kt_datatable_example_export_menu [data-kt-export]"
        );
        exportButtons.forEach((exportButton) => {
            exportButton.addEventListener("click", (e) => {
                e.preventDefault();
                const exportValue = e.target.getAttribute("data-kt-export");
                const target = document.querySelector(
                    ".dt-buttons .buttons-" + exportValue
                );
                target.click();
            });
        });
    };

    // Search Datatable --- official docs reference: https://datatables.net/reference/api/search()
    var handleSearchDatatable = () => {
        const filterSearch = document.querySelector(
            '[data-kt-filter="search"]'
        );
        filterSearch.addEventListener("keyup", function (e) {
            datatable.search(e.target.value).draw();
        });
    };

    // Public methods
    return {
        init: function () {
            table = document.querySelector("#kt_datatable_example");

            if (!table) {
                return;
            }

            initDatatable();
            exportButtons();
            handleSearchDatatable();
        },
    };
})();

// On document ready
KTUtil.onDOMContentLoaded(function () {
    KTDatatablesExample.init();
});
