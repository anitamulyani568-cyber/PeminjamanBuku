@extends('layouts.admin')

@section('page-title', 'Edit Buku')

@section('admin-content')
<div class="card">
    <div class="card-body p-4">
        @include('admin.books.form', ['book' => $book])
    </div>
</div>
@endsection
