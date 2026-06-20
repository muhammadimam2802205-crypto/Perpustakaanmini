<!-- resources/views/admin/buku/edit.blade.php -->
@extends('layouts.admin')

@section('title', 'Edit Buku')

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
                        <a class="nav-link text-success" href="{{ route('admin.buku.index') }}">Browse</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container p-3 mt-5">
        <div class="card p-2 mt-5">
            <h1 class="text-center fw-bold p-3">Form Edit Buku</h1>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.buku.update', $buku->id_buku) }}" method="post" enctype="multipart/form-data" class="mt-3 p-2">
                @csrf
                @method('PUT')

                <div class="d-flex flex-wrap gap-4">
                    <div class="mb-3">
                        <img src="{{ asset('imgDB/' . $buku->cover) }}" width="80px" height="80px">
                        <label class="form-label">Cover Buku</label>
                        <input class="form-control" type="file" name="cover">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Id Buku</label>
                        <input type="text" class="form-control" name="id_buku" value="{{ $buku->id_buku }}" required>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <label class="input-group-text">Kategori</label>
                    <select class="form-select" name="kategori">
                        <option value="{{ $buku->kategori }}">{{ $buku->kategori }}</option>
                        @foreach($kategori as $item)
                            <option value="{{ $item->kategori }}">{{ $item->kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fa-solid fa-book"></i></span>
                    <input type="text" class="form-control" name="judul" value="{{ $buku->judul }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pengarang</label>
                    <input type="text" class="form-control" name="pengarang" value="{{ $buku->pengarang }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Penerbit</label>
                    <input type="text" class="form-control" name="penerbit" value="{{ $buku->penerbit }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="date" class="form-control" name="tahun_terbit" value="{{ $buku->tahun_terbit }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Halaman</label>
                    <input type="number" class="form-control" name="jumlah_halaman" value="{{ $buku->jumlah_halaman }}" required>
                </div>

                <div class="form-floating mb-3">
                    <textarea class="form-control" name="buku_deskripsi" style="height: 100px">{{ $buku->buku_deskripsi }}</textarea>
                    <label>Sinopsis</label>
                </div>

                <button class="btn btn-success" type="submit">Update</button>
                <a class="btn btn-danger" href="{{ route('admin.buku.index') }}">Batal</a>
            </form>
        </div>
    </div>
@endsection