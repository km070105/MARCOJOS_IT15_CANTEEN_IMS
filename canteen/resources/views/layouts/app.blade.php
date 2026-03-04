{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Canteen IMS')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

{{-- ══════════════ NAVBAR ══════════════ --}}
<nav class="navbar">
    <a href="{{ route('products.index') }}" class="nav-brand">
        <div class="nav-brand-icon">🍱</div>
        <span class="nav-brand-name">Canteen Inventory Management System</span>
    </a>

    <div class="nav-links">
        <a href="{{ route('products.index') }}"
           class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <span>🛒</span> Products
        </a>
        <a href="{{ route('suppliers.index') }}"
           class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
            <span>🏭</span> Suppliers
        </a>
        <a href="{{ route('stock_entries.index') }}"
           class="nav-link {{ request()->routeIs('stock_entries.*') ? 'active' : '' }}">
            <span>📦</span> Stock Entries
        </a>
    </div>

    <div class="nav-right">
        <div class="nav-user">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
            <span class="nav-username">{{ auth()->user()->name ?? 'Admin' }}</span>
        </div>
    </div>
</nav>

{{-- ══════════════ FLASH MESSAGES ══════════════ --}}
@if (session('success'))
    <div class="flash flash-success" id="flash-msg">
        <span class="flash-icon">✓</span> {{ session('success') }}
        <button class="flash-close" onclick="this.parentElement.remove()">✕</button>
    </div>
@endif
@if (session('error'))
    <div class="flash flash-error" id="flash-msg">
        <span class="flash-icon">✕</span> {{ session('error') }}
        <button class="flash-close" onclick="this.parentElement.remove()">✕</button>
    </div>
@endif
@if (session('warning'))
    <div class="flash flash-warning" id="flash-msg">
        <span class="flash-icon">⚠</span> {{ session('warning') }}
        <button class="flash-close" onclick="this.parentElement.remove()">✕</button>
    </div>
@endif

<main class="page-wrap">
    @yield('content')
</main>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>