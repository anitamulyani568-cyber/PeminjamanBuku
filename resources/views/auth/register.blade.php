@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="auth-shell">
    <div class="row justify-content-center w-100">
        <div class="col-lg-5 col-md-7">
            <div class="card">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h3 mb-2">Buat akun baru</h1>
                    <p class="text-muted mb-4">Akun yang dibuat akan otomatis memiliki role user.</p>

                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" inputmode="numeric" name="phone" class="form-control" value="{{ old('phone') }}" minlength="11" maxlength="13" pattern="\d{11,13}" required>
                            @error('phone')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" minlength="8" maxlength="8" required>
                            <div class="form-text">Minimal 8 karakter.</div>
                            @error('password')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" minlength="8" maxlength="8" required>
                        </div>
                        <button class="btn btn-primary w-100">Register</button>
                    </form>

                    <p class="text-center mt-3 mb-0">
                        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
