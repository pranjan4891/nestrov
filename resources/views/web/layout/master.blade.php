<!DOCTYPE html>
<html>
<head>
    <title>@yield('title') - NESTROV</title>
    @php
        $settings = \App\Models\SiteSetting::first();
    @endphp

    <link rel="icon" type="image/png" href="{{ $settings && $settings->favicon ? asset('public/storage/' . $settings->favicon) : asset('public/images/neslogo2.png') }}">
    
    
    <link rel="stylesheet" href="{{ asset('public/css/style.css') }}">

    <link rel="stylesheet" href="{{ asset('public/css/app.css') }}">
</head>
<body>

    {{-- Header --}}
    @include('web.layout.partials.header')

    {{-- Page Content --}}
    <main style="min-height: 70vh;">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('web.layout.partials.footer')

</body>
</html>
