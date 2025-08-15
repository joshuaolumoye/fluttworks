<!doctype html>
<html class="no-js" lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Presiden – Fashion eCommerce HTML Template</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.png') }}">
    <!-- CSS ========================= -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/owlcarousel/css/owl.carousel.min.css')}}" />
    <link rel="stylesheet" href="{{ asset('assets/vendors/owlcarousel/css/owl.theme.default.min.css')}}" />
    <link rel="stylesheet" href="{{ asset('assets/css/font-awesome.min.css')}}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/flaticon.css')}}">
        
</head>
<body>
    @include('partials.header')
    @yield('content')
    @include('partials.footer')
    <!-- JS ============================================ -->

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js')}}"></script> 
    <script src="{{ asset('assets/js/jquery-2.2.4.js')}}"></script> 
    <script src="{{ asset('assets/vendors/owlcarousel/owl.carousel.min.js')}}"></script> 
    <script src="{{ asset('assets/js/custom.js')}}"></script>
</body>

</html>
</body>
</html>
