"use strict";
var KTAppEcommerceSalesSaveOrder = (function () {
    var e, t;
    return {
        init: function () {
            (() => {
                $("#kt_ecommerce_edit_order_date").flatpickr({
                    dateFormat: "d/m/Y",
                    defaultDate: new Date(),
                });

                (e = document.querySelector(
                    "#kt_ecommerce_edit_order_product_table"
                )),
                    (t = $(e).DataTable({
                        order: [],
                        scrollY: "400px",
                        scrollCollapse: !0,
                        paging: !1,
                        info: !1,
                        columnDefs: [{ orderable: !1, targets: 0 }],
                    }));
            })(),
                document
                    .querySelector(
                        '[data-kt-ecommerce-edit-order-filter="search"]'
                    )
                    .addEventListener("keyup", function (e) {
                        t.search(e.target.value).draw();
                    }),
                (() => {
                    const t = e.querySelectorAll('[type="checkbox"]'),
                        tableBody = document.querySelector(
                            "#selected_products_table tbody"
                        );
                    let productRowIndex = 0; // Variable para llevar el índice de la fila
                    let ee;
                    const tt = document.getElementById(
                            "kt_ecommerce_edit_order_form"
                        ),
                        r = document.getElementById(
                            "kt_ecommerce_edit_order_submit"
                        );
                    (ee = FormValidation.formValidation(tt, {
                        fields: {
                            provider: {
                                validators: {
                                    notEmpty: {
                                        message: "Se requierre un proveedor",
                                    },
                                },
                            },
                            payment_method: {
                                validators: {
                                    notEmpty: {
                                        message:
                                            "Se requiere tipo de comprobante",
                                    },
                                },
                            },
                            type_payment: {
                                validators: {
                                    notEmpty: {
                                        message: "Se requiere un tipo de pago",
                                    },
                                },
                            },
                            serie: {
                                validators: {
                                    notEmpty: {
                                        message: "Se requiere una serie",
                                    },
                                },
                            },
                            numero: {
                                validators: {
                                    notEmpty: {
                                        message: "Se requiere un numero",
                                    },
                                },
                            },
                            date: {
                                validators: {
                                    notEmpty: {
                                        message: "Se requiere una fecha",
                                    },
                                },
                            },
                            file_comprobante: {
                                validators: {
                                    file: {
                                        extension: "pdf",
                                        type: "application/pdf",
                                        maxSize: 2 * 1024 * 1024, // 2MB
                                        message:
                                            "El archivo debe ser PDF y no exceder 2MB.",
                                    },
                                },
                            },

                            productsCheck: {
                                validators: {
                                    callback: {
                                        message:
                                            "Debes agregar al menos un producto",
                                        callback: function (input) {
                                            const productos =
                                                document.querySelectorAll(
                                                    "tr.product-row"
                                                );
                                            return productos.length > 0;
                                        },
                                    },
                                },
                            },
                        },

                        plugins: {
                            trigger: new FormValidation.plugins.Trigger(),
                            bootstrap: new FormValidation.plugins.Bootstrap5({
                                rowSelector: ".fv-row",
                                eleInvalidClass: "",
                                eleValidClass: "",
                            }),
                        },
                    })),
                        t.forEach((checkbox) => {
                            checkbox.addEventListener("change", (event) => {
                                const row = checkbox.closest("tr");
                                const imagen = row
                                    .querySelector(
                                        '[data-kt-ecommerce-edit-order-filter="image"]'
                                    )
                                    .getAttribute(
                                        "data-kt-ecommerce-edit-image-filter"
                                    );
                                const imagensymbol = row
                                .querySelector(
                                    '[data-kt-ecommerce-edit-order-filter="image"]'
                                )
                                .getAttribute(
                                    "data-kt-ecommerce-edit-image-symbol"
                                );
                                // Extrae la URL de la imagen
                                const productName = row.querySelector(
                                    '[data-kt-ecommerce-edit-order-filter="product"]'
                                ).innerText;
                                const sku = row.querySelector(
                                    '[data-kt-ecommerce-edit-order-filter="sku"]'
                                ).innerText;
                                const productId = row.getAttribute(
                                    "data-kt-ecommerce-edit-order-id"
                                );

                                const cantidad =
                                    row.querySelector(
                                        '[data-kt-ecommerce-edit-order-filter="cantidad"]'
                                    )?.value ?? null;
                                const precio_total =
                                    row.querySelector(
                                        '[data-kt-ecommerce-edit-order-filter="precio_total"]'
                                    )?.value ?? null;
                                const cantidad_bonus =
                                    row.querySelector(
                                        '[data-kt-ecommerce-edit-order-filter="cantidad_bonus"]'
                                    )?.value ?? null;
                                const id_producto_bonus =
                                    row.querySelector(
                                        '[data-kt-ecommerce-edit-order-filter="id_producto_bonus"]'
                                    )?.value ?? null;

                                if (event.target.checked) {
                                    // Agrega la fila a la tabla
                                    const tr = document.createElement("tr");
                                    tr.classList.add(
                                        "border-top",
                                        "border-top-dashed",
                                        "product-row"
                                    );
                                    // Agrega un atributo para identificar la fila
                                    const subTr = document.createElement("tr");
                                    subTr.classList.add("subtable-row");
                                    tr.setAttribute(
                                        "data-product-id",
                                        productId
                                    );
                                    subTr.setAttribute(
                                        "data-subtable-for",
                                        productId
                                    );
                                    subTr.style.display = "none";
                                    
                                let imagevisible = '';

                                if (imagen !== "http://localhost/storage") {
                                    imagevisible = `<span class="symbol-label" style="background-image:url(${imagen});"></span>`;
                                } else {
                                    imagevisible = `<span class="symbol-label fs-2 fw-semibold bg-light-primary text-primary">${imagensymbol}</span>`;
                                }
                                    // Agrega un atributo para identificar la fila
                                    tr.innerHTML = `
                                <td style="height: 100px;" class="text-start align-middle">
                                    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-3">
                                        <!-- Imagen -->
                                        <a class="symbol symbol-50px flex-shrink-0">
                                            ${imagevisible}
                                        </a>
                                        <!-- Texto -->
                                        <div class="flex-grow-1 text-wrap">
                                            <div class="fw-bold text-gray-600 text-hover-primary fs-6">${productName}</div>
                                            <div class="fs-7 text-muted text-break">SKU: ${sku}</div>
                                        </div>
                                    </div>
                                </td>
                                <td style="height: 100px;" class="text-end fv-row">
                                    <input type="hidden" name="products[${productRowIndex}][id]" value="${productId}"/>
                                    <input type="text" class="form-control form-control-solid input-cantidad" name="products[${productRowIndex}][quantity]" value="[${cantidad}" placeholder="0" />
                                </td>
                                <td style="height: 100px;" class="text-end fv-row">
                                    <input type="text" class="form-control form-control-solid input-precio" name="products[${productRowIndex}][price]" value="[${precio_total}" placeholder="0.00" />                                    
                                </td>
                                <td style="height: 100px;" class="text-end">
                                <span class="total-celda" >0.00</span>
                                <input type="hidden" name="products[${productRowIndex}][subtotal]" value="0.00"/>
                                </td>
                                <td style="height: 100px;" class="text-end">
                                    <div class="d-flex flex-wrap justify-content-end gap-2">
                                        <button type="button" class="btn btn-icon btn-active-light-primary toggle"
                                            data-kt-docs-datatable-subtable="expand_row" title="Mostrar detalles">
                                            <span class="svg-icon fs-3 m-0 toggle-off" style="display:inline-block;">
                                                <i class="ki-duotone ki-plus-square fs-2hx">
                                                    <span class="path1"></span><span class="path2"></span><span class="path3"></span>
                                                </i>
                                            </span>
                                            <span class="svg-icon fs-3 m-0 toggle-on" style="display:none;">
                                                <i class="ki-duotone ki-minus-square fs-2hx">
                                                    <span class="path1"></span><span class="path2"></span>
                                                </i>
                                            </span>
                                        </button>

                                            <a href="#" class="btn btn-icon btn-active-light-danger btn-eliminar" title="Eliminar producto">
                                                <i class="ki-duotone ki-trash fs-2hx">
                                                    <span class="path1"></span><span class="path2"></span><span class="path3"></span>
                                                    <span class="path4"></span><span class="path5"></span>
                                                </i>
                                            </a>
                                    </div>
                                </td>

                            `;
                                    const selectId = `kt_docs_select_rich_${productId}`;
                                    subTr.innerHTML = `
                                <td style="height: 100px;">
                                    <select id="${selectId}"
                                        class="form-select form-select-solid"
                                        data-placeholder="Seleccione una opción"
                                        name="products[${productRowIndex}][provider_id_bonus]"
                                        data-allow-clear="true" >
                                        <option value=""></option>
                                        ${selectHtml}
                                    </select>
                                </td>
                                <td style="height: 100px;">
                                    <input type="text" class="form-control form-control-solid input-cantidad-bonus " name="products[${productRowIndex}][quantity_bonus]" value="[${cantidad_bonus}" placeholder="0" />
                                </td>
                                <td style="height: 100px;">
                                </td>
                                <td>
                                </td style="height: 100px;">
                                <td>
                                </td style="height: 100px;">
                            `;
                                    tableBody.appendChild(tr);
                                    tableBody.appendChild(subTr);

                                    if (
                                        id_producto_bonus !== null &&
                                        id_producto_bonus !== ""
                                    ) {
                                        const selectElement =
                                            subTr.querySelector(`#${selectId}`);
                                        selectElement.innerHTML = `<option value=""></option>${selectHtml}`;

                                        // Establece el valor si existe entre las opciones
                                        selectElement.value = id_producto_bonus;

                                        // Verificación extra opcional
                                        if (
                                            !selectElement.querySelector(
                                                `option[value="${id_producto_bonus}"]`
                                            )
                                        ) {
                                            console.warn(
                                                `ID "${id_producto_bonus}" no encontrado en el select.`
                                            );
                                        }
                                    }

                                    function ajustarColspanParaMovil() {
                                        const isMobile =
                                            window.innerWidth <= 500; // Puedes ajustar el breakpoint
                                        // Selecciona todos los selects que tengan el patrón de id
                                        document
                                            .querySelectorAll(
                                                'select[id^="kt_docs_select_rich_"]'
                                            )
                                            .forEach((select) => {
                                                const td = select.closest("td");
                                                if (td) {
                                                    if (isMobile) {
                                                        td.setAttribute(
                                                            "colspan",
                                                            "3"
                                                        );
                                                    } else {
                                                        td.removeAttribute(
                                                            "colspan"
                                                        );
                                                    }
                                                }
                                            });
                                    }

                                    // Ejecutar al cargar la página
                                    window.addEventListener(
                                        "load",
                                        ajustarColspanParaMovil
                                    );
                                    // Ejecutar al redimensionar pantalla
                                    window.addEventListener(
                                        "resize",
                                        ajustarColspanParaMovil
                                    );

                                    const select = subTr.querySelector(
                                        "#" + selectId
                                    );
                                    if (select) {
                                        $(select).select2({
                                            placeholder:
                                                "Seleccione una opción",
                                            templateSelection: optionFormat,
                                            templateResult: optionFormat,
                                        });
                                    }

                                    // Después de tableBody.appendChild(tr);
                                    const toggleBtn = tr.querySelector(
                                        '[data-kt-docs-datatable-subtable="expand_row"]'
                                    );
                                    toggleBtn.addEventListener("click", (e) => {
                                        e.preventDefault();
                                        const subtableRow =
                                            tableBody.querySelector(
                                                `tr[data-subtable-for="${productId}"]`
                                            );

                                        if (subtableRow) {
                                            const isHidden =
                                                subtableRow.style.display ===
                                                "none";
                                            subtableRow.style.display = isHidden
                                                ? "table-row"
                                                : "none";

                                            // Cambia visibilidad de íconos
                                            toggleBtn.querySelector(
                                                ".toggle-off"
                                            ).style.display = isHidden
                                                ? "none"
                                                : "inline-block";
                                            toggleBtn.querySelector(
                                                ".toggle-on"
                                            ).style.display = isHidden
                                                ? "inline-block"
                                                : "none";
                                        }
                                    });

                                    const inputCantidad =
                                        tr.querySelector(".input-cantidad");
                                    const inputCantidadBonus =
                                        subTr.querySelector(
                                            ".input-cantidad-bonus"
                                        );
                                    const inputperception =
                                        document.querySelector(
                                            ".input-perception"
                                        );
                                    const inputPrecio =
                                        tr.querySelector(".input-precio");
                                    // Aplica el mask para decimales (por ejemplo, dos decimales)
                                    Inputmask({
                                        alias: "decimal",
                                        digits: 2,
                                        rightAlignNumerics: false,
                                        placeholder: "",
                                    }).mask(inputPrecio);
                                    Inputmask({
                                        alias: "decimal",
                                        digits: 2,
                                        rightAlignNumerics: false,
                                        placeholder: "",
                                    }).mask(inputperception);
                                    Inputmask({
                                        alias: "integer",
                                        rightAlignNumerics: false,
                                        placeholder: "",
                                    }).mask(inputCantidad);
                                    Inputmask({
                                        alias: "integer",
                                        rightAlignNumerics: false,
                                        placeholder: "",
                                    }).mask(inputCantidadBonus);
                                    const celdaTotal =
                                        tr.querySelector(".total-celda");
                                    const inputTotal = tr.querySelector(
                                        'input[name="products[' +
                                            productRowIndex +
                                            '][subtotal]"]'
                                    );
                                    const btnEliminar =
                                        tr.querySelector(".btn-eliminar");

                                    function actualizarTotal() {
                                        const cantidad =
                                            parseFloat(
                                                Inputmask.unmask(
                                                    inputCantidad.value,
                                                    { alias: "numeric" }
                                                )
                                            ) || 0;
                                        const precio =
                                            parseFloat(
                                                Inputmask.unmask(
                                                    inputPrecio.value,
                                                    { alias: "decimal" }
                                                )
                                            ) || 0;
                                        celdaTotal.textContent = (
                                            cantidad * precio
                                        ).toFixed(2);
                                        inputTotal.value =
                                            celdaTotal.textContent;
                                        actualizarTotalesTabla();
                                    }

                                    inputCantidad.addEventListener(
                                        "input",
                                        actualizarTotal
                                    );
                                    inputPrecio.addEventListener(
                                        "input",
                                        actualizarTotal
                                    );

                                    inputperception.addEventListener(
                                        "input",
                                        actualizarTotal
                                    );
                                    actualizarTotal();

                                    if (btnEliminar) {
                                        // Evento para eliminar la fila al hacer clic en el botón de eliminar
                                        btnEliminar.addEventListener(
                                            "click",
                                            function (event) {
                                                event.preventDefault();

                                                // Desmarca el checkbox correspondiente
                                                const checkbox =
                                                    document.querySelector(
                                                        `#kt_ecommerce_edit_order_product_table tr[data-kt-ecommerce-edit-order-id="${productId}"] input[type="checkbox"]`
                                                    );
                                                if (checkbox)
                                                    checkbox.checked = false;

                                                tr.remove();
                                                subTr.remove();

                                                actualizarMensajeVacioTablaSeleccionados();
                                                actualizarTotalesTabla();
                                            }
                                        );
                                    }

                                    actualizarMensajeVacioTablaSeleccionados();

                                    ee.addField(
                                        `products[${productRowIndex}][quantity]`,
                                        {
                                            validators: {
                                                notEmpty: {
                                                    message: "Obligatorio",
                                                },
                                            },
                                        }
                                    );

                                    ee.addField(
                                        `products[${productRowIndex}][price]`,
                                        {
                                            validators: {
                                                notEmpty: {
                                                    message: "Obligatorio",
                                                },
                                            },
                                        }
                                    );

                                    productRowIndex++; // Incrementa para la siguiente fila
                                } else {
                                    // Elimina la fila de la tabla
                                    const tr = tableBody.querySelector(
                                        `tr[data-product-id="${productId}"]`
                                    );
                                    if (tr) tableBody.removeChild(tr);
                                    const subTr = tableBody.querySelector(
                                        `tr.subtable-row[data-subtable-for="${productId}"]`
                                    );
                                    if (subTr) tableBody.removeChild(subTr);
                                    actualizarMensajeVacioTablaSeleccionados();
                                }

                                // Aquí puedes actualizar el total si lo necesitas
                            });

                            if (checkbox.checked) {
                                checkbox.dispatchEvent(new Event("change"));
                            }
                        });

                    // Revalidate Select2 input. For more info, plase visit the official plugin site: https://select2.org/
                    $(tt.querySelector('[name="provider"]')).on(
                        "change",
                        function () {
                            // Revalidate the field when an option is chosen
                            ee.revalidateField("provider");
                        }
                    );
                    // Revalidate Select2 input. For more info, plase visit the official plugin site: https://select2.org/
                    $(tt.querySelector('[name="payment_method"]')).on(
                        "change",
                        function () {
                            // Revalidate the field when an option is chosen
                            ee.revalidateField("payment_method");
                        }
                    );
                    $(tt.querySelector('[name="type_payment"]')).on(
                        "change",
                        function () {
                            // Revalidate the field when an option is chosen
                            ee.revalidateField("type_payment");
                        }
                    );
                    const btnEliminarArchivo = tt.querySelector(
                        ".btn-eliminar-archivo"
                    );

                    if (btnEliminarArchivo) {
                        // Evento para eliminar la fila al hacer clic en el botón de eliminar
                        btnEliminarArchivo.addEventListener(
                            "click",
                            function (event) {
                                event.preventDefault();

                                document.getElementById("file_comprobante").value =
                                    "";
                                ee.revalidateField("file_comprobante");
                            }
                        );
                    }

                    r.addEventListener("click", (o) => {
                        o.preventDefault(),
                            ee &&
                                ee.validate().then(function (e) {
                                    console.log("validated!"),
                                        "Valid" == e
                                            ? (r.setAttribute(
                                                  "data-kt-indicator",
                                                  "on"
                                              ),
                                              (r.disabled = !0),
                                              setTimeout(function () {
                                                  r.removeAttribute(
                                                      "data-kt-indicator"
                                                  );
                                                  Swal.fire({
                                                      text: "¡El formulario se ha presentado con éxito!",
                                                      icon: "success",
                                                      buttonsStyling: !1,
                                                      confirmButtonText:
                                                          "Ok, lo tengo!",
                                                      customClass: {
                                                          confirmButton:
                                                              "btn btn-primary",
                                                      },
                                                  }).then(function (result) {
                                                      if (result.isConfirmed) {
                                                          r.disabled = !1;
                                                          tt.submit(); // <-- Esto envía el formulario al action definido en el form
                                                      }
                                                  });
                                              }, 2000))
                                            : Swal.fire({
                                                  html: "Lo siento, parece que hay algunos errores detectados, intente nuevamente.",
                                                  icon: "error",
                                                  buttonsStyling: !1,
                                                  confirmButtonText:
                                                      "Ok, lo tengo!",
                                                  customClass: {
                                                      confirmButton:
                                                          "btn btn-primary",
                                                  },
                                              });
                                });
                    });
                })(),
                (() => {})();
        },
    };
})();

KTUtil.onDOMContentLoaded(function () {
    KTAppEcommerceSalesSaveOrder.init();
});

function actualizarMensajeVacioTablaSeleccionados() {
    const tbody = document.querySelector("#selected_products_table tbody");
    const filas = tbody.querySelectorAll("tr[data-product-id]");
    const mensaje = document.getElementById("selected_products_empty");
    if (filas.length === 0) {
        mensaje.style.display = "";
        actualizarTotalesTabla();
    } else {
        mensaje.style.display = "none";
    }
}
function actualizarTotalesTabla() {
    let subtotal = 0;

    // Sumar subtotales de cada producto
    document
        .querySelectorAll("#selected_products_table .total-celda")
        .forEach(function (td) {
            subtotal += parseFloat(td.textContent) || 0;
        });

    // Mostrar subtotal
    document.getElementById("subtotal_td").textContent = subtotal.toFixed(2);

    // Verificar estado del checkbox
    document
        .getElementById("flexCheckChecked")
        .addEventListener("change", actualizarTotalesTabla);
    let igv = 0;

    if (document.getElementById("flexCheckChecked").checked) {
        igv = parseFloat(document.querySelector(".input-igv")?.value) || 0;
        if (isNaN(igv) || igv < 0) {
            igv = 0;
        }
    }

    // Obtener percepción
    let perception =
        parseFloat(document.querySelector(".input-perception")?.value) || 0;

    // Calcular IGV
    const igvAmount = (subtotal * igv) / 100;

    document.getElementById("igv").textContent = igvAmount.toFixed(2);
    document.getElementById("igv_amount_input").value = igvAmount.toFixed(2);

    const grandTotal = subtotal + igvAmount + perception;

    // Mostrar total final
    document.getElementById("grand_total_td").textContent =
        grandTotal.toFixed(2);
    document.getElementById("grand_total").value = grandTotal.toFixed(2);
}
