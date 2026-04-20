@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-shell">
    <div class="row justify-content-center w-100">
        <div class="col-lg-5 col-md-7">
            <div class="card">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h3 mb-2">Masuk ke sistem</h1>
                    <p class="text-muted mb-4">Gunakan akun admin atau user untuk mengakses dashboard masing-masing.</p>

                    <form method="POST" action="{{ route('login.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" autocomplete="email" autocapitalize="off" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" autocomplete="current-password" required>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Ingat saya</label>
                        </div>
                        <button class="btn btn-primary w-100">Login</button>
                    </form>

                    <p class="text-center mt-3 mb-0">
                        Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
