<!-- resources/views/admin/buku/index.blade.php -->
@extends('layouts.admin')

@section('title', 'Kelola Buku')

@section('admin-content')
    <nav class="navbar navbar-expand-lg bg-body-tertiary mt-5">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('assets/logoNav.png') }}" alt="logo" width="120px">
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-success" href="{{ route('admin.buku.create') }}">Tambah Buku</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="p-4">
        <!-- Search -->
        <form action="{{ route('admin.buku.index') }}" method="get" class="mt-5">
            <div class="input-group d-flex justify-content-end mb-3">
                <input class="border p-2 rounded rounded-end-0 bg-tertiary" type="text" name="keyword" placeholder="cari data buku...">
                <button class="border border-start-0 bg-light rounded rounded-start-0" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Card Buku -->
        <div class="layout-card-custom d-flex flex-wrap justify-content-center gap-4">
            @foreach($buku as $item)
            <div class="card" style="width: 15rem;">
                <img src="{{ asset('imgDB/' . $item->cover) }}" class="card-img-top" alt="coverBuku" height="250px">
                <div class="card-body">
                    <h5 class="card-title">{{ $item->judul }}</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Kategori : {{ $item->kategori }}</li>
                    <li class="list-group-item">Id Buku : {{ $item->id_buku }}</li>
                </ul>
                <div class="card-body">
                    <a class="btn btn-success" href="{{ route('admin.buku.edit', $item->id_buku) }}">Edit</a>
                    <form action="{{ route('admin.buku.destroy', $item->id_buku) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data buku?')">Delete</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endsection