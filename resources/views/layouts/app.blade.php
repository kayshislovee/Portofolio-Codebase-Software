<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('company.name'))</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logoCodebase.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logoCodebase.png') }}">
    <script>
        try { if (sessionStorage.getItem('cb-loaded') === '1') document.documentElement.classList.add('loader-skip'); } catch (e) {}
    </script>
    <noscript><style>#page-loader{display:none!important}.reveal{opacity:1!important}</style></noscript>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans text-ink antialiased">
    <div id="page-loader" class="page-loader" aria-hidden="true">
        <div class="page-loader-inner">
            <img src="{{ asset('images/logoCodebase.png') }}" alt="" class="page-loader-logo">
            <div class="page-loader-bar"><span></span></div>
            <div class="page-loader-pct">0%</div>
        </div>
    </div>

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('sections.contact')
    @include('partials.footer')
</body>
</html>
