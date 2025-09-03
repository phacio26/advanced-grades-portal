<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('adminlte.title', 'MUST Portal') }} | Password Reset</title>
    
    {{-- We will use the standard AdminLTE CSS for consistency --}}
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">
    
    {{-- Our custom CSS file for this page --}}
    <link rel="stylesheet" href="{{ asset('css/custom-login.css') }}">
    
    <link rel="icon" type="image/png" href="{{ asset('img/must_logo.png') }}">
</head>
<body class="pw-reset-page">
    <div class="pw-reset-container">
        <div class="pw-reset-box">
            @yield('content')
        </div>
    </div>
</body>
</html>