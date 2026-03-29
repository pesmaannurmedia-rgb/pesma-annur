<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Template Meta Title & Core Vite CSS (Including Icons & Fonts) -->
    @include('layouts.partials.title-meta', ['title' => 'Landing Page'])
    @include('layouts.partials.head-css')

    <!-- CSRF Token for Custom AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Custom Landing User Stylesheet if any -->
    <link rel="stylesheet" href="{{ asset('assets/landing/css/style.css') }}?v=1">
    
    @stack('styles')
</head>
<body class="landing-layout">
    
    <!-- Integration: Custom Navbar infused with Template UI (Dark Mode & Icons) -->
    @include('partials.landing.navbar')
    
    @if(view()->exists('partials.landing.alerts'))
        @include('partials.landing.alerts')
    @endif

    <main class="landing-main-content mt-4">
        @yield('content')
    </main>

    @if(view()->exists('partials.landing.footer'))
        @include('partials.landing.footer')
    @endif
    
    @if(view()->exists('partials.landing.modals'))
        @include('partials.landing.modals')
    @endif

    <!-- Template Core Scripts (Vite JS & Config) -->
    @include("layouts.partials.footer-scripts")
    @vite(['resources/js/app.js','resources/js/layout.js'])
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            window.fetchOptions = { headers: { 'X-CSRF-TOKEN': csrfToken } };
        });
    </script>
    
    @stack('scripts')
</body>
</html>
