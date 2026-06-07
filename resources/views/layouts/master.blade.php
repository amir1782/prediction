<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- Fonts and Icons -->
    <!-- CSS Files -->
    <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/main.css')}}">

    <title>@yield('title')</title>
</head>
<body class="bg-light">
    @include('layouts.partials.header')
    @include('layouts.partials.navbar')
    @yield('content')
    @include('layouts.partials.footer')

    <!-- Core JS Files -->
    <script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
</body>
</html>
