@extends('layouts.admin')

@section('page-title', 'Daftar Anggota')

@section('admin-content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Daftar Anggota</h4>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Tambah Anggota</a>
</div>
<div class="card">

    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>

                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>


            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td title="{{ $user->name }}">{{ \Illuminate\Support\Str::limit($user->name, 24) }}</td>
                        <td title="{{ $user->email }}">{{ \Illuminate\Support\Str::limit($user->email, 30) }}</td>
                        <td><span class="badge text-bg-dark">{{ $user->role }}</span></td>
                        <td>{{ $user->created_at?->format('d M Y') }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-primary me-1">Detail</a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning me-1">Edit</a>
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user {{ $user->name }}? Semua data peminjaman akan hilang.')" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada user.</td></tr>
                @endforelse
            </tbody>

        </table>
    </div>
</div>

@include('partials.custom-pagination', ['paginator' => $users])
@endsection
