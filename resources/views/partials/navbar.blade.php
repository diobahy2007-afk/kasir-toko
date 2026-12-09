{{-- File: resources/views/partials/navbar.blade.php --}}
<nav class="navbar">
    <div class="brand">🛒 Kasir Toko</div>
    <ul>
        <li><a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
        {{-- Menu lain ditambahkan di Tahap 2 dan 3 --}}
    </ul>
    <div class="navbar-user">
        <span>{{ auth()->user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</nav>