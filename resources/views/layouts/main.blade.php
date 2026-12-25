<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <meta name="robots" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Painel de Gestão Hoteleira">
    <meta property="og:title" content="Painel de Gestão Hoteleira">
    <meta property="og:description" content="Painel de Gestão Hoteleira">
    <meta property="og:image" content="{{ asset('assest/images/logo.png') }}">
    <meta name="format-detection" content="telephone=no">
    <title>@yield('title', 'Painel de Gestão Hoteleira')</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('assest/images/favicon.png') }}">
    <link href="{{ asset('assest/vendor/jquery-nice-select/css/nice-select.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assest/vendor/dotted-map/css/contrib/jquery.smallipop-0.3.0.min.css') }}" type="text/css" media="all">
    <link href="{{ asset('assest/vendor/owl-carousel/owl.carousel.css') }}" rel="stylesheet">
    <link href="{{ asset('assest/vendor/bootstrap-select/dist/css/bootstrap-select.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assest/vendor/datepicker/css/bootstrap-datepicker.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assest/vendor/swiper/css/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assest/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assest/css/theme-black.css') }}" rel="stylesheet">
</head>
<body class="dark-theme @yield('body_class')">
    <div id="preloader">
        <div class="lds-ripple">
            <div></div>
            <div></div>
        </div>
    </div>

    <div id="main-wrapper">
        @section('header_title')
            <div class="headaer-title">
                <h1 class="font-w600 mb-0">@yield('page_title', 'Painel')</h1>
                @hasSection('breadcrumbs')
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            @yield('breadcrumbs')
                        </ol>
                    </nav>
                @endif
            </div>
        @endsection

        @include('layouts.header')
        @include('layouts.sidebar')

        <div class="content-body">
            @yield('content')
        </div>

        @include('layouts.footer')
    </div>

    <script src="{{ asset('assest/vendor/global/global.min.js') }}"></script>
    <script src="{{ asset('assest/vendor/chart.js/Chart.bundle.min.js') }}"></script>
    <script src="{{ asset('assest/vendor/jquery-nice-select/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assest/vendor/bootstrap-select/dist/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('assest/vendor/datepicker/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('assest/vendor/owl-carousel/owl.carousel.js') }}"></script>
    <script src="{{ asset('assest/vendor/swiper/js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assest/vendor/apexchart/apexchart.js') }}"></script>
    <script src="{{ asset('assest/vendor/peity/jquery.peity.min.js') }}"></script>
    <script src="{{ asset('assest/js/custom.min.js') }}"></script>
    <script src="{{ asset('assest/js/deznav-init.js') }}"></script>
    <script src="{{ asset('assest/js/demo.js') }}"></script>
    <script src="{{ asset('assest/js/styleSwitcher.js') }}"></script>
    @stack('scripts')
</body>
</html>
