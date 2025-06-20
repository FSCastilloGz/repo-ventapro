"use strict";

// Class definition
var KTDatatablesExample = function () {
    // Shared variables
    var table;
    var datatable;

    // Private functions
    var initDatatable = function () {
        // Set date data order
        const tableRows = table.querySelectorAll('tbody tr');

        // tableRows.forEach(row => {
        //     const dateRow = row.querySelectorAll('td');
        //     const realDate = moment(dateRow[3].innerHTML, "DD MMM YYYY, LT").format(); // select date from 4th column in table
        //     dateRow[3].setAttribute('data-order', realDate);
        // });

        // Init datatable --- more info on datatables: https://datatables.net/manual/
        datatable = $(table).DataTable({
            "info": false,
            'order': [],
            'pageLength': 10,
            'scrollX': true,
            'scrollCollapse': true,
            'fixedColumns': {
                left: 0,
                right: 1
            },
            'columnDefs': [
                // {
                //     'targets': 0,
                //     'orderable': false
                // },
                {
                    'targets': -1, // Última columna
                    'searchable': false // <-- Esto excluye la última columna de la búsqueda global
                }]
        });
    }

    // Hook export buttons
    var exportButtons = () => {
        const documentTitle = 'Reporte';
        var buttons = new $.fn.DataTable.Buttons(table, {
            buttons: [{
                extend: 'copyHtml5',
                title: documentTitle,
                exportOptions: {
                    columns: ':not(:last-child)'
                    // Excluye la primera y la última columna
                }
            },
            {
                extend: 'excelHtml5',
                title: documentTitle,
                exportOptions: {
                    columns: ':not(:last-child)'
                    // Excluye la primera y la última columna
                }
            },
            {
                extend: 'csvHtml5',
                title: documentTitle,
                exportOptions: {
                    columns: ':not(:last-child)'
                    // Excluye la primera y la última columna
                },
                boom: true
            },
            {
                extend: 'pdfHtml5',
                title: documentTitle,
                exportOptions: {
                    columns: ':not(:last-child)'
                    // Excluye la primera y la última columna
                },
                customize: function (doc) {
                    // Encabezados en negrita, centrados y con fondo gris claro
                    doc.styles.tableHeader = {
                        bold: true,
                        fontSize: 12,
                        color: 'black',
                        fillColor: '#eeeeee',
                        alignment: 'center'
                    };
                    // Contenido de las celdas
                    doc.styles.tableBodyEven = {
                        fontSize: 11,
                        color: 'black',
                        alignment: 'center'
                    };
                    doc.styles.tableBodyOdd = {
                        fontSize: 11,
                        color: 'black',
                        alignment: 'center'
                    };
                    // Opcional: ancho de columnas
                    doc.content[1].table.widths = ['*', '*', '*'];
                }
            }
            ]
        }).container().appendTo($('#kt_datatable_example_buttons'));

        // Hook dropdown menu click event to datatable export buttons
        const exportButtons = document.querySelectorAll(
            '#kt_datatable_example_export_menu [data-kt-export]');
        exportButtons.forEach(exportButton => {
            exportButton.addEventListener('click', e => {
                e.preventDefault();

                // Get clicked export value
                const exportValue = e.target.getAttribute('data-kt-export');
                const target = document.querySelector('.dt-buttons .buttons-' +
                    exportValue);

                // Trigger click event on hidden datatable export buttons
                target.click();
            });
        });
    }

    // Search Datatable --- official docs reference: https://datatables.net/reference/api/search()
    var handleSearchDatatable = () => {
        const filterSearch = document.querySelector('[data-kt-filter="search"]');
        filterSearch.addEventListener('keyup', function (e) {
            datatable.search(e.target.value).draw();
        });
    }

    // Filter Datatable
    var handleFilterDatatable = () => {
        // Select filter options
        const filterPayment = document.querySelectorAll(
            '[data-kt-docs-table-filter="name_type"] [name="name_type"]');
        const filterButton = document.querySelector('[data-kt-docs-table-filter="filter"]');

        // Filter datatable on submit
        filterButton.addEventListener('click', function () {
            // Get filter values
            let nameType = '';

            // Get payment value
            filterPayment.forEach(r => {
                if (r.checked) {
                    nameType = r.value;
                }

                // Reset payment value if "All" is selected
                if (nameType === 'all') {
                    nameType = '';
                }
            });

            // Filter datatable --- official docs reference: https://datatables.net/reference/api/search()
            datatable.search(nameType).draw();
        });
    }

    // Reset Filter
    var handleResetForm = () => {
        // Select reset button
        const resetButton = document.querySelector('[data-kt-docs-table-filter="reset"]');
        const filterPayment = document.querySelectorAll(
            '[data-kt-docs-table-filter="name_type"] [name="name_type"]');

        // Reset datatable
        resetButton.addEventListener('click', function () {
            // Reset payment type
            filterPayment[0].checked = true;

            datatable.search('').draw();
        });
    }
    // Public methods
    return {
        init: function () {
            table = document.querySelector('#kt_datatable_example');

            if (!table) {
                return;
            }

            initDatatable();
            exportButtons();
            handleSearchDatatable();
            handleFilterDatatable();
            handleResetForm();
        }
    };
}();

// Filtro personalizado por data-filter
$.fn.dataTable.ext.search.push(function (settings, data, dataIndex, rowData, counter) {
    // Obtén el valor seleccionado del filtro
    let nameType = '';
    document.querySelectorAll('[data-kt-docs-table-filter="name_type"] [name="name_type"]').forEach(r => {
        if (r.checked) {
            nameType = r.value;
        }
    });

    // Si el filtro es "all" o vacío, muestra todas las filas
    if (nameType === '' || nameType === 'all') {
        return true;
    }

    // Obtén el valor del atributo data-filter de la fila actual
    var table = $('#kt_datatable_example').DataTable();
    var row = table.row(dataIndex).node();
    var dataFilter = $(row).find('td[data-filter]').data('filter');

    // Compara el filtro con el valor de data-filter
    return dataFilter == nameType;
});



// On document ready
KTUtil.onDOMContentLoaded(function () {
    KTDatatablesExample.init();
});
