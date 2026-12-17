<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="msapplication-TileColor" content="#066fd1" />
    <meta name="theme-color" content="#066fd1" />
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
    <meta name="apple-mobile-web-app-capable" content="yes" />
    <meta name="mobile-web-app-capable" content="yes" />
    <meta name="HandheldFriendly" content="True" />
    <meta name="MobileOptimized" content="320" />
    <title>@yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('styles')
</head>

<body>
    <div class="page">
        @include('admin.partials.header')
        @include('admin.partials.menu')
        <div class="page-wrapper">
            <div class="page-header d-print-none" aria-label="Page header">
                <div class="container-xl">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <h2 class="page-title">@yield('title')</h2>
                        </div>
                        @yield('create-button')
                    </div>
                </div>
            </div>
            <main id="content" class="page-body">
                <div class="container-xl">
                    @include('admin.partials.alerts')
                    @yield('content')
                </div>
            </main>
            <footer class="footer footer-transparent d-print-none">
                @include('admin.partials.footer')
            </footer>
        </div>
    </div>
    @yield('js')
</body>

</html>