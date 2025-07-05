"use strict";
var KTAppEcommerceSalesSaveOrder = (function () {
    var e, t;
    return {
        init: function () {
            (() => {
                $("#kt_ecommerce_edit_order_date").flatpickr({
                    dateFormat: "d/m/Y",
                });
                const r = (e) => {
                    if (!e.id) return e.text;
                    var t = document.createElement("span"),
                        r = "";
                    return (
                        (r +=
                            '<img src="' +
                            e.element.getAttribute("data-kt-select2-country") +
                            '" class="rounded-circle h-20px me-2" alt="image"/>'),
                        (r += e.text),
                        (t.innerHTML = r),
                        $(t)
                    );
                };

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

                            if (event.target.checked) {
                                // Agrega la fila a la tabla
                                const tr = document.createElement("tr");
                                tr.setAttribute("data-product-id", productId);
                                tr.innerHTML = `
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <!--begin::Thumbnail-->
                                            <a
                                                class="symbol symbol-50px">
                                                <span class="symbol-label"
                                                    style="background-image:url(${imagen});"></span>
                                            </a>
                                            <!--end::Thumbnail-->
                                            <div class="ms-5">
                                                <a
                                                    class="fw-bold text-gray-600 text-hover-primary">${productName}</a>
                                                    <div class="fs-7 text-muted">SKU: ${sku}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <input type="hidden" name="products[${productRowIndex}][id]" value="${productId}"/>
                                        <input type="text" class="form-control form-control-solid input-cantidad" name="products[${productRowIndex}][quantity]"/>
                                    </td>
                                    <td class="text-end">
                                    <div class="input-group input-group-solid">
                                        <span class="input-group-text">S/.</span>
                                        <input type="text" class="form-control input-precio" name="products[${productRowIndex}][price]" />
                                    </div>
                                    </td>
                                    <td class="text-end">S/. <span class="total-celda">0.00</span></td>
                                    <td class="text-end">
                                        <a href="#" class="btn btn-icon btn-light-danger">
                                            <i class="ki-duotone ki-trash fs-2hx"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                                        </a>
                                    </td>
                                `;
                                tableBody.appendChild(tr);
                                // Después de tableBody.appendChild(tr);
                                const inputCantidad =
                                    tr.querySelector(".input-cantidad");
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
                                    alias: "numeric",
                                    mask: "9",
                                    repeat: 10,
                                    greedy: false,
                                    rightAlignNumerics: false,
                                }).mask(inputCantidad);
                                const celdaTotal =
                                    tr.querySelector(".total-celda");
                                const btnEliminar =
                                    tr.querySelector(".btn-light-danger");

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
                                actualizarTotal();

                                // Evento para eliminar la fila al hacer clic en el botón de eliminar
                                btnEliminar.addEventListener(
                                    "click",
                                    function (e) {
                                        e.preventDefault();
                                        // Desmarca el checkbox correspondiente
                                        const checkbox = document.querySelector(
                                            `#kt_ecommerce_edit_order_product_table tr[data-kt-ecommerce-edit-order-id="${productId}"] input[type="checkbox"]`
                                        );
                                        if (checkbox) checkbox.checked = false;
                                        tr.remove();
                                        actualizarMensajeVacioTablaSeleccionados();
                                        actualizarTotalesTabla();
                                    }
                                );

                                actualizarMensajeVacioTablaSeleccionados();
                                productRowIndex++; // Incrementa para la siguiente fila

                            } else {
                                // Elimina la fila de la tabla
                                const tr = tableBody.querySelector(
                                    `tr[data-product-id="${productId}"]`
                                );
                                if (tr) tableBody.removeChild(tr);
                                actualizarMensajeVacioTablaSeleccionados();
                            }

                            // Aquí puedes actualizar el total si lo necesitas
                        });
                    });
                    const d = () => {
                            const e = r.querySelector("span"),
                                t = r.querySelectorAll(
                                    '[data-kt-ecommerce-edit-order-filter="product"]'
                                );
                            t.length < 1
                                ? (e.classList.remove("d-none"),
                                  (o.innerText = "0.00"))
                                : (e.classList.add("d-none"), i(t));
                        },
                        i = (e) => {
                            let t = 0;
                            e.forEach((e) => {
                                const r = parseFloat(
                                    e.querySelector(
                                        '[data-kt-ecommerce-edit-order-filter="price"]'
                                    ).innerText
                                );
                                t = parseFloat(t + r);
                            }),
                                (o.innerText = t.toFixed(2));
                        };
                })(),
                (() => {
                    let e;
                    const t = document.getElementById(
                            "kt_ecommerce_edit_order_form"
                        ),
                        r = document.getElementById(
                            "kt_ecommerce_edit_order_submit"
                        );
                    (e = FormValidation.formValidation(t, {
                        fields: {
                            payment_method: {
                                validators: {
                                    notEmpty: {
                                        message: "Payment method is required",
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
                        r.addEventListener("click", (o) => {
                            o.preventDefault(),
                                e &&
                                    e.validate().then(function (e) {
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
                                                          text: "Form has been successfully submitted!",
                                                          icon: "success",
                                                          buttonsStyling: !1,
                                                          confirmButtonText:
                                                              "Ok, got it!",
                                                          customClass: {
                                                              confirmButton:
                                                                  "btn btn-primary",
                                                          },
                                                      }).then(function (
                                                          result
                                                      ) {
                                                          if (
                                                              result.isConfirmed
                                                          ) {
                                                              r.disabled = !1;
                                                              t.submit(); // <-- Esto envía el formulario al action definido en el form
                                                          }
                                                      });
                                                  }, 2000))
                                                : Swal.fire({
                                                      html: "Sorry, looks like there are some errors detected, please try again.",
                                                      icon: "error",
                                                      buttonsStyling: !1,
                                                      confirmButtonText:
                                                          "Ok, got it!",
                                                      customClass: {
                                                          confirmButton:
                                                              "btn btn-primary",
                                                      },
                                                  });
                                    });
                        });
                })();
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
    // Selecciona todas las celdas de total de productos
    document
        .querySelectorAll("#selected_products_table .total-celda")
        .forEach(function (td) {
            subtotal += parseFloat(td.textContent) || 0;
        });

    // Actualiza el subtotal
    // document.getElementById('subtotal_td').textContent = '$' + subtotal.toFixed(2);

    // // Calcula el VAT (si es 0%, siempre será 0)
    // document.getElementById('vat_td').textContent = '$0.00';

    // // Shipping fijo, puedes cambiarlo si es variable
    // const shipping = 5.00;
    // document.getElementById('shipping_td').textContent = '$' + shipping.toFixed(2);

    // Grand Total = subtotal + shipping + VAT
    // const grandTotal = subtotal + shipping;
    const grandTotal = subtotal;
    document.getElementById("grand_total_td").textContent =
        "S/. " + grandTotal.toFixed(2);
}
