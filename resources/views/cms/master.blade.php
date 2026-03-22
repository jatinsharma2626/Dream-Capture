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

</body>


</html>
