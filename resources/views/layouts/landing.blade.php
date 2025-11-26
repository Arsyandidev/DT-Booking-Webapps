
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('landing') }}/css/style.css">
    <link rel="stylesheet" href="{{ asset('landing') }}/css/responsive.css">
    <link rel="stylesheet" href="{{ asset('landing') }}/css/plugin.css">
    <link rel="stylesheet" href="{{ asset('landing') }}/css/font.css">
    @stack('css')

    <!-- document title -->
    <title>Dua Transisi Studio</title>
</head>

<body>
    <!-- MAIN WRAPPER START
            ============================================= -->
    <div class="main-wrapper clearfix">
        <!-- HEADER START
                ============================================= -->
        @include('layouts.components.header')
        <!-- HEADER END -->
        @yield('content')
        <!-- Footer -->
        @include('layouts.components.footer-2')
        <!-- end Footer -->
    </div>
    <!-- MAIN WRAPPER END -->
    <!-- Footer Scripts
            ============================================= -->
    <!-- JavaScripts
        ============================================= -->
    <script src="{{ asset('landing') }}/js/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('landing') }}/js/jquery.smartmenus.min.js"></script>
    <script src="{{ asset('landing') }}/js/aos.js"></script>
    <script src="{{ asset('landing') }}/js/swiper-bundle.min.js"></script>
    <script src="{{ asset('landing') }}/js/lightgallery-all.min.js"></script>
    <script src="{{ asset('landing') }}/js/imagesloaded.pkgd.min.js"></script>
    <script src="{{ asset('landing') }}/js/isotope.js"></script>
    <script src="{{ asset('landing') }}/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    </script>
    @stack('js')
</body>

</html>
