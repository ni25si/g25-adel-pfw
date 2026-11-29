<!--

=========================================================
* Volt Pro - Premium Bootstrap 5 Dashboard
=========================================================

* Product Page: https://themesberg.com
* Copyright 2021 Themesberg (https://themesberg.com)
* License (https://getbootstrap.com)

* Designed and coded by https://themesberg.com

=========================================================

* The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software. Please contact us to request a removal.

-->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<!-- Primary Meta Tags -->
<title>Laperin - Authentication</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<!-- Favicon -->
<link rel="icon" href="{{ asset('assets-guest/img/laperin.png') }}">
<link rel="apple-touch-icon" sizes="120x120" href="{{asset('assets-admin')}}/assets/img/favicon/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="{{asset('assets-admin')}}/assets/img/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="{{asset('assets-admin')}}/assets/img/favicon/favicon-16x16.png">
<link rel="manifest" href="{{asset('assets-admin')}}/assets/img/favicon/site.webmanifest">
<link rel="mask-icon" href="{{asset('assets-admin')}}/assets/img/favicon/safari-pinned-tab.svg" color="#ffffff">
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="theme-color" content="#ffffff">

<!-- Google Web Fonts -->
<link rel="preconnect" href="https://googleapis.com">
<link rel="preconnect" href="https://gstatic.com" crossorigin>
<link href="https://googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

<!-- Icon Font Stylesheet -->
<link href="https://cloudflare.com" rel="stylesheet">
<link href="https://jsdelivr.net" rel="stylesheet">
<link type="text/css" href="{{ asset('assets-admin/vendor/@fortawesome/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

<!-- Sweet Alert -->
<link type="text/css" href="{{asset('assets-admin')}}/vendor/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet">

<!-- Notyf -->
<link type="text/css" href="{{asset('assets-admin')}}/vendor/notyf/notyf.min.css" rel="stylesheet">

<!-- Customized Bootstrap Stylesheet & Template Stylesheet -->
<link rel="stylesheet" href="{{ asset('assets-admin/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets-admin/css/style.css') }}">

<!-- Volt CSS -->
<link type="text/css" href="{{asset('assets-admin')}}/css/volt.css" rel="stylesheet">

<style>
    html, body { height: 100%; margin: 0; }
    .fmxw-500 { max-width: 500px; }
    .icon-xs { width: 1rem; height: 1rem; }
    .icon-xxs { width: 0.875rem; height: 0.875rem; }
    .btn-gray-800 { background-color: #1f2937; color: #ffffff; }
    .btn-gray-800:hover { background-color: #111827; color: #ffffff; }
    .bg-white label, .bg-white h1, .bg-white span { color: #1f2937; }
    .bg-white .form-control { background-color: #ffffff; color: #1f2937; border: 1px solid #d1d5db; }
</style>

</head>
<body>
    <main>
        <!-- Section -->
        <section class="min-vh-100 py-4 d-flex align-items-center justify-content-center">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 d-flex align-items-center justify-content-center">
                        @yield('content')
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Core -->
<script src="{{asset('assets-admin')}}/vendor/@popperjs/core/dist/umd/popper.min.js"></script>
<script src="{{asset('assets-admin')}}/vendor/bootstrap/dist/js/bootstrap.min.js"></script>

<!-- Vendor JS -->
<script src="{{asset('assets-admin')}}/vendor/onscreen/dist/on-screen.umd.min.js"></script>

<!-- Slider -->
<script src="{{asset('assets-admin')}}/vendor/nouislider/distribute/nouislider.min.js"></script>

<!-- Smooth scroll -->
<script src="{{asset('assets-admin')}}/vendor/smooth-scroll/dist/smooth-scroll.polyfills.min.js"></script>

<!-- Charts -->
<script src="{{asset('assets-admin')}}/vendor/chartist/dist/chartist.min.js"></script>
<script src="{{asset('assets-admin')}}/vendor/chartist-plugin-tooltips/dist/chartist-plugin-tooltip.min.js"></script>

<!-- Datepicker -->
<script src="{{asset('assets-admin')}}/vendor/vanillajs-datepicker/dist/js/datepicker.min.js"></script>

<!-- Sweet Alerts 2 -->
<script src="{{asset('assets-admin')}}/vendor/sweetalert2/dist/sweetalert2.all.min.js"></script>

<!-- Moment JS -->
<script src="https://cloudflare.com"></script>

<!-- Vanilla JS Datepicker -->
<script src="{{asset('assets-admin')}}/vendor/vanillajs-datepicker/dist/js/datepicker.min.js"></script>

<!-- Notyf -->
<script src="{{asset('assets-admin')}}/vendor/notyf/notyf.min.js"></script>

<!-- Simplebar -->
<script src="{{asset('assets-admin')}}/vendor/simplebar/dist/simplebar.min.js"></script>

<!-- Github buttons -->
<script async defer src="https://github.io"></script>

<!-- Volt JS -->
<script src="{{asset('assets-admin')}}/js/volt.js"></script>

</body>

</html>
