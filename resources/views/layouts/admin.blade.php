@extends('layouts.app')

@section('content')
<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="mb-4">
            <div class="fw-semibold fs-5">{{ config('app.name', 'Peminjaman Buku') }}</div>
            <div class="text-white-50 small">Panel Admin</div>
        </div>

        <div class="nav flex-column gap-1">
            <a class="nav-link rounded {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="nav-link rounded {{ request()->routeIs('admin.books.*') ? 'active' : '' }}" href="{{ route('admin.books.index') }}">Buku</a>
            <a class="nav-link rounded {{ request()->routeIs('admin.borrowings.index') && ! request('status') ? 'active' : '' }}" href="{{ route('admin.borrowings.index') }}">Peminjaman</a>
            <a class="nav-link rounded {{ request()->routeIs('admin.borrowings.index') && request('status') === 'pending' ? 'active' : '' }}" href="{{ route('admin.borrowings.index', ['status' => 'pending']) }}">Pending</a>
            <a class="nav-link rounded {{ request()->routeIs('admin.borrowings.index') && request('status') === 'borrowed' ? 'active' : '' }}" href="{{ route('admin.borrowings.index', ['status' => 'borrowed']) }}">Dipinjam</a>
            <a class="nav-link rounded {{ request()->routeIs('admin.borrowings.index') && request('status') === 'returned' ? 'active' : '' }}" href="{{ route('admin.borrowings.index', ['status' => 'returned']) }}">Dikembalikan</a>
            <a class="nav-link rounded {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">User</a>
        </div>
    </aside>

    <section class="admin-main">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">@yield('page-title', 'Admin Panel')</h1>
                <p class="text-muted mb-0">Kelola buku, user, dan status peminjaman.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="soft-badge bg-light text-dark">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-dark">Logout</button>
                </form>
            </div>
        </div>

        @yield('admin-content')
    </section>
</div>
@endsection
