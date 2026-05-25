@php
    $porto = asset('porto_ecommerce/assets');
@endphp

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <title>Fashion Store - @yield('title')</title>
        <link rel="icon" type="image/x-icon" href="{{ $porto }}/images/icons/favicon.png">

        <script>
            WebFontConfig = {
                google: { families: [ 'Open+Sans:300,400,600,700,800', 'Poppins:300,400,500,600,700', 'Shadows+Into+Light:400' ] }
            };
            (function (d) {
                var wf = d.createElement('script'), s = d.scripts[0];
                wf.src = '{{ $porto }}/js/webfont.js';
                wf.async = true;
                s.parentNode.insertBefore(wf, s);
            })(document);
        </script>

        <link rel="stylesheet" href="{{ $porto }}/css/bootstrap.min.css">
        <link rel="stylesheet" href="{{ $porto }}/css/style.min.css">
        <link rel="stylesheet" type="text/css" href="{{ $porto }}/vendor/fontawesome-free/css/all.min.css">
        <style>
            .app-content {
                padding-top: 3rem;
                padding-bottom: 4rem;
            }

            .app-content .card {
                border: 1px solid #e7e7e7;
                border-radius: .2rem;
                box-shadow: 0 .2rem 1rem rgba(0, 0, 0, .04);
            }

            .app-content .card-header {
                border-bottom: 1px solid #ededed;
            }

            .app-content .form-label {
                font-weight: 600;
                color: #555;
            }

            .app-content .invalid-feedback {
                display: block;
            }

            .app-content img {
                object-fit: cover;
            }

            .ms-auto { margin-left: auto !important; }
            .ms-1 { margin-left: .25rem !important; }
            .ms-2 { margin-left: .5rem !important; }
            .ms-3 { margin-left: 1rem !important; }
            .me-1 { margin-right: .25rem !important; }
            .me-2 { margin-right: .5rem !important; }
            .me-3 { margin-right: 1rem !important; }
            .gap-2 > * + * { margin-left: .5rem; }
            .gap-3 > * + * { margin-left: 1rem; }
            .fw-bold { font-weight: 700 !important; }
            .fw-normal { font-weight: 400 !important; }
            .text-decoration-none { text-decoration: none !important; }
            .text-decoration-line-through { text-decoration: line-through !important; }
            .text-end { text-align: right !important; }
            .align-middle th,
            .align-middle td { vertical-align: middle !important; }
            .rounded-pill { border-radius: 50rem !important; }
            .rounded-circle { border-radius: 50% !important; }
            .border-2 { border-width: 2px !important; }
        </style>
        @yield('styles')
    </head>
    <body>
        <div class="page-wrapper">
            @include('layouts.partials.navbar')

            <main class="main">
                <div class="container app-content">
                    @yield('content')
                </div>
            </main>

            @include('layouts.partials.footer')
        </div>

        <div class="loading-overlay">
            <div class="bounce-loader">
                <div class="bounce1"></div>
                <div class="bounce2"></div>
                <div class="bounce3"></div>
            </div>
        </div>

        <a id="scroll-top" href="#top" title="Top" role="button"><i class="icon-angle-up"></i></a>

        <script src="{{ $porto }}/js/jquery.min.js"></script>
        <script src="{{ $porto }}/js/bootstrap.bundle.min.js"></script>
        <script src="{{ $porto }}/js/plugins.min.js"></script>
        <script src="{{ $porto }}/js/main.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        @session('success')
            <script>
                Swal.fire({ position: 'top-end', icon: 'success', title: "{{ session('success') }}", showConfirmButton: false, timer: 2500 });
            </script>
        @endsession
        @session('error')
            <script>
                Swal.fire({ position: 'top-end', icon: 'error', title: "{{ session('error') }}", showConfirmButton: false, timer: 2500 });
            </script>
        @endsession
        @session('info')
            <script>
                Swal.fire({ position: 'top-end', icon: 'info', title: "{{ session('info') }}", showConfirmButton: false, timer: 2500 });
            </script>
        @endsession
        @yield('scripts')
    </body>
</html>
