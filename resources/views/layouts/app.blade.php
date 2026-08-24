<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Student Portal'))</title>

    <!-- Local Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    @stack('styles')
    @yield('styles')
</head>
<body>
    <div class="app-layout">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <!-- Main Wrapper -->
        <div class="main-wrapper">
            <!-- Topbar -->
            <header class="topbar">
                <div class="topbar-left">
                    <button class="mobile-toggle" id="mobile-toggle" aria-label="Toggle Sidebar">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="12" x2="21" y2="12"></line>
                            <line x1="3" y1="6" x2="21" y2="6"></line>
                            <line x1="3" y1="18" x2="21" y2="18"></line>
                        </svg>
                    </button>
                    <h2 class="topbar-title">@yield('title', 'Dashboard')</h2>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="content-area">
                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-info">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please check the form for errors:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Main Page Content --}}
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="footer">
                &copy; {{ date('Y') }} {{ config('app.name', 'Student Portal') }}. All rights reserved.
            </footer>
        </div>
    </div>

    <!-- Local Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
    @yield('scripts')
</body>
</html>
