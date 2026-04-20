@extends('layouts.app')

@section('title', 'Sistem Peminjaman Buku')

@section('content')
<div class="page-hero p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="soft-badge bg-white text-dark mb-3">Laravel | Bootstrap 5 | MySQL</span>
            <h1 class="display-5 fw-bold">Sistem peminjaman buku yang rapi, cepat, dan mudah dipakai.</h1>
            <p class="lead text-white-50 mb-4">Kelola buku, peminjaman, dan pengembalian dalam satu dashboard admin dan user yang sederhana.</p>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('login') }}" class="btn btn-light btn-lg">Login</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Register</a>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card bg-white text-dark">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Fitur utama</h2>
                    <ul class="mb-0">
                        <li>Role admin dan user dengan middleware.</li>
                        <li>CRUD buku, approval peminjaman, dan pengembalian.</li>
                        <li>Riwayat peminjaman user dan dashboard statistik admin.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h3 class="h5">Admin Panel</h3>
                <p class="text-muted mb-0">Kelola buku, user, dan status peminjaman dari panel khusus admin.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h3 class="h5">User Area</h3>
                <p class="text-muted mb-0">Lihat katalog buku, pinjam buku, dan ajukan pengembalian dari akun user.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h3 class="h5">Responsive</h3>
                <p class="text-muted mb-0">Tampilan tetap enak dipakai di desktop maupun mobile dengan Bootstrap 5.</p>
            </div>
        </div>
    </div>
</div>
@endsection
