<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>CMS | DREAM CAPTURE</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />

   <link rel="shortcut icon" href="{{ asset('cms/assets/images/favicon.ico') }}">

<!-- Vendor css -->
<link href="{{ asset('cms/assets/css/vendor.min.css') }}" rel="stylesheet" type="text/css">

<!-- App css -->
<link href="{{ asset('cms/assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style">

<!-- Icons css -->
<link href="{{ asset('cms/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">

<!-- snow css -->
<link href="{{ asset('cms/assets/vendor/quill/quill.snow.css') }}" rel="stylesheet" type="text/css" />

<!-- Theme Config Js -->
<script src="{{ asset('cms/assets/js/config.js') }}" defer></script>

 <link href="{{ asset('cms/assets/vendor/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('cms/assets/vendor/datatables.net-responsive-bs5/css/responsive.bootstrap5.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('cms/assets/vendor/datatables.net-fixedcolumns-bs5/css/fixedColumns.bootstrap5.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('cms/assets/vendor/datatables.net-fixedheader-bs5/css/fixedHeader.bootstrap5.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('cms/assets/vendor/datatables.net-buttons-bs5/css/buttons.bootstrap5.min.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('cms/assets/vendor/datatables.net-select-bs5/css/select.bootstrap5.min.css') }}" rel="stylesheet"
        type="text/css" />

    <style>
        .topbar-menu .logo-sm svg {
            display: block;
        }

        html[data-sidenav-size="condensed"] .app-topbar .logo .logo-lg {
            display: none !important;
        }

        html[data-sidenav-size="condensed"] .app-topbar .logo .logo-sm {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            width: 42px;
        }

        html[data-sidenav-size="condensed"] .app-topbar .logo {
            width: 42px !important;
            min-width: 42px !important;
            overflow: hidden;
        }

        html[data-sidenav-size="condensed"] .sidenav-menu .side-nav .side-nav-link .menu-icon {
            min-width: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .quill-snow-editor.ql-container {
            height: auto !important;
        }

        .quill-snow-editor .ql-editor {
            height: auto !important;
            min-height: 150px;
            max-height: 220px;
        }
    </style>

</head>

<body>
    <div class="wrapper">
        <div class="sidenav-menu">
            @include('cms.sidebar')
        </div>
        <header class="app-topbar">
            @include('cms.navbar')
        </header>
        <div class="page-content">

            @yield('content')

            <!-- Footer Start -->
            <footer class="footer">
                <div class="page-container">
                    <div class="row">
                        <div class="col-md-6 text-center text-md-start">
                            <script>document.write(new Date().getFullYear())</script> © Dream Capture
                        </div>
                        {{-- <div class="col-md-6">
                            <div class="text-md-end footer-links d-none d-md-block">
                                <a href="javascript: void(0);">About</a>
                                <a href="javascript: void(0);">Support</a>
                                <a href="javascript: void(0);">Contact Us</a>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <script src="{{ asset('cms/assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('cms/assets/js/app.js') }}"></script>
    <script src="{{ asset('cms/assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('cms/assets/js/pages/dashboard.js') }}"></script>
    <script src="{{ asset('cms/assets/vendor/quill/quill.min.js') }}"></script>
    <script src="{{ asset('cms/assets/js/components/form-quilljs.js') }}"></script>
    <script src="{{ asset('cms/assets/js/components/form-slugify.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const html = document.documentElement;
            const logo = document.getElementById('cmsNavbarLogo');
            const largeLogos = [
                document.getElementById('cmsNavbarLogoLgLight'),
                document.getElementById('cmsNavbarLogoLgDark'),
            ].filter(Boolean);
            const smallLogos = [
                document.getElementById('cmsNavbarLogoSmLight'),
                document.getElementById('cmsNavbarLogoSmDark'),
            ].filter(Boolean);

            if (!logo || !largeLogos.length || !smallLogos.length) {
                return;
            }

            const syncNavbarLogo = () => {
                const isCondensed = html.getAttribute('data-sidenav-size') === 'condensed';

                logo.style.width = isCondensed ? '42px' : '';
                logo.style.minWidth = isCondensed ? '42px' : '';
                logo.style.overflow = isCondensed ? 'hidden' : '';

                largeLogos.forEach(function (item) {
                    item.style.display = isCondensed ? 'none' : '';
                });

                smallLogos.forEach(function (item) {
                    item.style.display = isCondensed ? 'inline-flex' : 'none';
                    item.style.alignItems = isCondensed ? 'center' : '';
                    item.style.justifyContent = isCondensed ? 'center' : '';
                    item.style.width = isCondensed ? '42px' : '';
                });
            };

            syncNavbarLogo();

            const observer = new MutationObserver(syncNavbarLogo);
            observer.observe(html, { attributes: true, attributeFilter: ['data-sidenav-size'] });
        });
    </script>
    @yield('scripts')

</body>


</html>
