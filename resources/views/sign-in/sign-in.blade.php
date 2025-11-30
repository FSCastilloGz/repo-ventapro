<!DOCTYPE html>
<!--
Author: Keenthemes
Product Name: MetronicProduct Version: 8.2.6
Purchase: https://1.envato.market/EA4JP
Website: http://www.keenthemes.com
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Dribbble: www.dribbble.com/keenthemes
Like: www.facebook.com/keenthemes
License: For each use you must have a valid license purchased only from above link in order to legally use the theme for your project.
-->
<html lang="en">
<!--begin::Head-->

<head>
    <base href="../../../" />
    <title>Inicia sesión</title>
    <meta charset="utf-8" />
    <meta name="description"
        content="The most advanced Bootstrap 5 Admin Theme with 40 unique prebuilt layouts on Themeforest trusted by 100,000 beginners and professionals. Multi-demo, Dark Mode, RTL support and complete React, Angular, Vue, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel versions. Grab your copy now and get life-time updates for free." />
    <meta name="keywords"
        content="metronic, bootstrap, bootstrap 5, angular, VueJs, React, Asp.Net Core, Rails, Spring, Blazor, Django, Express.js, Node.js, Flask, Symfony & Laravel starter kits, admin themes, web design, figma, web development, free templates, free admin themes, bootstrap theme, bootstrap template, bootstrap dashboard, bootstrap dak mode, bootstrap button, bootstrap datepicker, bootstrap timepicker, fullcalendar, datatables, flaticon" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="Metronic - The World's #1 Selling Bootstrap Admin Template by KeenThemes" />
    <meta property="og:url" content="https://keenthemes.com/metronic" />
    <meta property="og:site_name" content="Metronic by Keenthemes" />
    <link rel="canonical" href="http://preview.keenthemes.comauthentication/layouts/fancy/sign-in.html" />
    <link rel="shortcut icon" href="{{ asset('media/logos/favicon.ico') }}" />
    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link href="{{ asset('plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!--end::Global Stylesheets Bundle-->
    <script>
        // Frame-busting to prevent site from being loaded within a frame without permission (click-jacking) if (window.top != window.self) { window.top.location.replace(window.self.location.href); }
    </script>
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body" class="app-blank">
    <!--begin::Theme mode setup on page load-->
    <script>
        var defaultThemeMode = "light";
        var themeMode;
        if (document.documentElement) {
            if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
                themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
            } else {
                if (localStorage.getItem("data-bs-theme") !== null) {
                    themeMode = localStorage.getItem("data-bs-theme");
                } else {
                    themeMode = defaultThemeMode;
                }
            }
            if (themeMode === "system") {
                themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
            }
            document.documentElement.setAttribute("data-bs-theme", themeMode);
        }
    </script>
    <!--end::Theme mode setup on page load-->
    <!--begin::Root-->
    <div class="d-flex flex-column flex-root" id="kt_app_root">
        <!--begin::Authentication - Sign-in -->
        <div class="d-flex flex-column flex-lg-row flex-column-fluid">
            <!--begin::Logo-->
            <a href="index.html" class="d-block d-lg-none mx-auto py-20">
                <img alt="Logo" src="{{ asset('media/logos/Vector_2_dark.svg') }}" class="theme-light-show h-25px" />
                <img alt="Logo" src="{{ asset('media/logos/Vector_2.svg') }}" class="theme-dark-show h-25px" />
            </a>
            <!--end::Logo-->
            <!--begin::Aside-->
            <div class="d-flex flex-column flex-column-fluid flex-center w-lg-50 p-10">
                <!--begin::Wrapper-->
                <div class="d-flex justify-content-between flex-column-fluid flex-column w-100 mw-450px">
                    <!--begin::Header-->
                    <div class="d-flex flex-stack py-2">
                        <!--begin::Back link-->
                        <div class="me-2"></div>
                        <!--end::Back link-->
                        <!--begin::Sign Up link-->
                        <div class="m-0">
                        </div>
                        <!--end::Sign Up link=-->
                    </div>
                    <!--end::Header-->
                    <!--begin::Body-->
                    <div class="py-20">
                        <!--begin::Form-->
                        <form class="form w-100" novalidate="novalidate" id="kt_sign_in_form"
                            action="{{ route('authentication.process') }}" method="POST">
                            @csrf
                            <!--begin::Body-->
                            <div class="card-body">
                                <!--begin::Heading-->
                                <div class="text-start mb-10">
                                    <!--begin::Title-->
                                    <h1 class="text-gray-900 mb-3 fs-3x" data-kt-translate="sign-in-title">Inicia sesión
                                    </h1>
                                    <!--end::Title-->
                                    <!--begin::Text-->
                                    <div class="text-gray-500 fw-semibold fs-6" data-kt-translate="general-desc">Procesa
                                        sin límites y maximiza tus ganancias</div>
                                    <!--end::Link-->
                                </div>
                                <!--begin::Heading-->
                                <!--begin::Input group=-->
                                <div class="fv-row mb-8">
                                    <!--begin::Email-->
                                    <input type="text" placeholder="Usuario" name="user" autocomplete="off"
                                        data-kt-translate="sign-in-input-email"
                                        class="form-control form-control-solid" />
                                    <!--end::Email-->
                                </div>
                                <!--end::Input group=-->
                                <div class="fv-row mb-7 position-relative">
                                    <!--begin::Password-->
                                    <input type="password" placeholder="Contraseña" name="password" autocomplete="off"
                                        data-kt-translate="sign-in-input-password"
                                        class="form-control form-control-solid" id="password-input" />
                                    <button type="button"
                                        class="btn btn-sm btn-icon position-absolute top-50 end-0 translate-middle-y me-3 d-none"
                                        id="toggle-password-btn"
                                        style="z-index:2;" onclick="togglePasswordVisibility()" tabindex="-1">
                                        <i id="toggle-password-icon" class="ki-duotone ki-eye fs-1">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                            <span class="path3"></span>
                                        </i>
                                    </button>
                                    <input type="hidden" name="g-recaptcha-response" id="g-recaptcha-response">
                                    <!--end::Password-->
                                </div> <!--end::Input group=-->
                                <!--begin::Wrapper-->
                                <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-10">
                                    <div></div>
                                    <!--begin::Link-->
                                    <a data-bs-toggle="popover" data-bs-dismiss="true" data-bs-placement="bottom"
                                        data-bs-content="Comuníquese con el administrador para restablecer su contraseña."
                                        class="link-primary" data-kt-translate="sign-in-forgot-password">¿Olvidaste tu
                                        contraseña?</a>
                                    <!--end::Link-->
                                </div>
                                <!--end::Wrapper-->
                                <!--begin::Actions-->
                                <div class="d-flex flex-stack">
                                    <!--begin::Submit-->
                                    <button type="submit" id="kt_sign_in_submit"
                                        class="btn btn-light-primary me-2 flex-shrink-0">
                                        <!--begin::Indicator label-->
                                        <span class="indicator-label">Conectar</span>
                                        <!--end::Indicator label-->
                                        <!--begin::Indicator progress-->
                                        <span class="indicator-progress">
                                            <span data-kt-translate="general-progress">Por favor, espera...</span>
                                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                        </span>
                                        <!--end::Indicator progress-->
                                    </button>
                                    <!--end::Submit-->
                                    <!--begin::Social-->
                                    <div class="d-flex align-items-center">
                                    </div>
                                    <!--end::Social-->
                                </div>
                                <!--end::Actions-->
                            </div>
                            <!--begin::Body-->
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Body-->
                    <!--begin::Footer-->
                    <div class="m-0">
                        <!--begin::Toggle-->
                        <!--end::Toggle-->
                        <!--begin::Menu-->
                        <!--end::Menu-->
                    </div>
                    <!--end::Footer-->
                </div>
                <!--end::Wrapper-->
            </div>
            <!--end::Aside-->
            <!--begin::Body-->
            <div class="d-none d-lg-flex flex-lg-row-fluid w-50 bgi-size-cover bgi-position-y-center bgi-position-x-start bgi-no-repeat"
                style="background-image: url({{ asset('media/auth/bg11.png') }})"></div>
            <!--begin::Body-->
        </div>
        <!--end::Authentication - Sign-in-->
    </div>
    <!--end::Root-->
    <!--begin::Javascript-->
    <script>
        var hostUrl = "assets/";
    </script>
    <!--begin::Global Javascript Bundle(mandatory for all pages)-->
    <script src="{{ asset('plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('js/scripts.bundle.js') }}"></script>
    <!--end::Global Javascript Bundle-->
    <!--begin::Custom Javascript(used for this page only)-->
    <script>
        "use strict";
        var KTSigninGeneral = (function() {
            var t, e, r;
            return {
                init: function() {
                    (t = document.querySelector("#kt_sign_in_form")),
                    (e = document.querySelector("#kt_sign_in_submit")),
                    (r = FormValidation.formValidation(t, {
                        fields: {
                            user: {
                                validators: {
                                    stringLength: {
                                        max: 100,
                                        message: 'El usuario no puede tener más de 100 caracteres',
                                    },
                                    notEmpty: {
                                        message: "Se requiere el usuario",
                                    },
                                },
                            },
                            password: {
                                validators: {
                                    notEmpty: {
                                        message: "Se requiere la contraseña",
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
                    e.addEventListener("click", function(i) {
                        i.preventDefault();

                        // Cambiar el texto y mostrar el spinner
                        var label = e.querySelector('.indicator-label');
                        var progress = e.querySelector('.indicator-progress');

                        label.style.display = 'none';
                        progress.style.display = 'inline-block';

                        r.validate().then(function(validationResult) {
                            // Simular un retraso antes de restaurar el estado del botón
                            var emailInput = t.querySelector('input[name="user"]');
                            var passwordInput = t.querySelector('input[name="password"]');
                            if (emailInput.value.trim() !== '' && passwordInput.value.trim() !==
                                '' && emailInput.value.length <= 8) {

                                if (validationResult === "Valid") {
                                    setTimeout(function() {
                                            // Restaurar el estado del botón
                                            label.style.display = 'inline';
                                            progress.style.display = 'none';
                                            // grecaptcha.ready(function() {
                                            //     grecaptcha.execute(
                                            //         '6LeRUEwrAAAAAMpjuX7vS3EHJ2H_Tvoi41_2y1wm', {
                                            //             action: 'login'
                                            //         }).then(function(token) {
                                            //         document.getElementById(
                                            //             'g-recaptcha-response'
                                            //             ).value = token;
                                                    t.submit();
                                            //     });
                                            // });
                                            t.submit();
                                        },
                                        2000
                                    ); // Cambia 2000 a la cantidad de milisegundos que desees (2000 = 2 segundos)
                                }
                            } else {
                                label.style.display = 'inline';
                                progress.style.display = 'none';
                                Swal.fire({
                                    text: "Lo siento, parece que hay algunos errores detectados, intente nuevamente.",
                                    icon: "error",
                                    buttonsStyling: true,
                                    confirmButtonText: "¡Ok lo tengo!",
                                    customClass: {
                                        confirmButton: "btn btn-light-primary",
                                    },
                                });
                            }
                        });
                    });
                },
            };
        })();
        KTUtil.onDOMContentLoaded(function() {
            KTSigninGeneral.init();
        });
    </script>
    <script>
        "use strict";
        // Obtén el valor de la notificación desde el servidor
        var notification = "{{ session('notification') }}";
    </script>
    <script>
        "use strict";
        var KTErrorGeneral = (function() {
            return {
                init: function() {
                    Swal.fire({
                        text: "Lo sentimos, el correo electrónico o la contraseña son incorrectos, intente nuevamente.",
                        icon: "error",
                        buttonsStyling: true,
                        confirmButtonText: "¡Ok lo tengo!",
                        customClass: {
                            confirmButton: "btn btn-light-primary",
                        },
                    });
                },
            };
        })();
        var KTBajaGeneral = (function() {
            return {
                init: function() {
                    Swal.fire({
                        text: "Lo sentimos, Su cuenta esta desactivada.",
                        icon: "error",
                        buttonsStyling: true,
                        confirmButtonText: "¡Ok lo tengo!",
                        customClass: {
                            confirmButton: "btn btn-light-primary",
                        },
                    });
                },
            };
        })();
        var KTNotRobot = (function() {
            return {
                init: function() {
                    Swal.fire({
                        text: "No utilice bots, por favor verifique que no es un robot.",
                        icon: "error",
                        buttonsStyling: true,
                        confirmButtonText: "¡Ok lo tengo!",
                        customClass: {
                            confirmButton: "btn btn-light-primary",
                        },
                    });
                },
            };
        })();
        document.addEventListener("DOMContentLoaded", function() {
            if (notification === "denied") {
                KTErrorGeneral.init();
            }
            if(notification === "not-robot") {
                KTNotRobot.init();
            }
            if(notification === "baja") {
                KTBajaGeneral.init();
            }
        });
    </script>
    <script>
        // Mostrar/ocultar el botón del ojo según el contenido del input
        document.getElementById('password-input').addEventListener('input', function() {
            var btn = document.getElementById('toggle-password-btn');
            if (this.value.length > 0) {
                btn.classList.remove('d-none');
            } else {
                btn.classList.add('d-none');
            }
        });

        function togglePasswordVisibility() {
            var input = document.getElementById('password-input');
            var icon = document.getElementById('toggle-password-icon');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove('ki-eye-slash');
                icon.classList.add('ki-eye');
                icon.innerHTML = `
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                `;
            } else {
                input.type = "password";
                icon.classList.remove('ki-eye');
                icon.classList.add('ki-eye-slash');
                icon.innerHTML = `
                    <span class="path1"></span>
                    <span class="path2"></span>
                    <span class="path3"></span>
                    <span class="path4"></span>
                `;
            }
        }
    </script>
     <!--end::Custom Javascript-->
    <!--end::Javascript-->
    <script src="https://www.google.com/recaptcha/api.js?render=6LeRUEwrAAAAAMpjuX7vS3EHJ2H_Tvoi41_2y1wm"></script>
</body>
<!--end::Body-->

</html>
