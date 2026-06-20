<!-- resources/views/member/buku/index.blade.php -->
@extends('layouts.member')

@section('title', 'Daftar Buku')

@section('member-content')
    <div class="p-4 mt-5">
        <!-- Filter Kategori -->
        <div class="d-flex gap-2 mt-5 justify-content-center">
            <form action="{{ route('member.buku.index') }}" method="get" class="layout-card-custom d-flex flex-wrap justify-content-center gap-2">
                <button class="btn btn-primary" type="submit">Semua</button>
                <button type="submit" name="informatika" class="btn btn-outline-primary">Informatika</button>
                <button type="submit" name="bisnis" class="btn btn-outline-primary">Bisnis</button>
                <button type="submit" name="filsafat" class="btn btn-outline-primary">Filsafat</button>
                <button type="submit" name="novel" class="btn btn-outline-primary">Novel</button>
                <button type="submit" name="sains" class="btn btn-outline-primary">Sains</button>
            </form>
        </div>

        <!-- Search -->
        <form action="{{ route('member.buku.index') }}" method="get" class="mt-5">
            <div class="input-group d-flex justify-content-end mb-3">
                <input class="border p-2 rounded rounded-end-0 bg-tertiary" type="text" name="keyword" placeholder="cari judul atau kategori buku...">
                <button class="border border-start-0 bg-light rounded rounded-start-0" type="submit" name="search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
        </form>

        <!-- Card Buku -->
        <div class="d-flex flex-wrap justify-content-center gap-4">
            @foreach($buku as $item)
            <div class="card" style="width: 15rem;">
                <img src="{{ asset('imgDB/' . $item->cover) }}" class="card-img-top" alt="coverBuku" height="250px">
                <div class="card-body">
                    <h5 class="card-title">{{ $item->judul }}</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Kategori : {{ $item->kategori }}</li>
                </ul>
                <div class="card-body">
                    <a class="btn btn-success" href="{{ route('member.buku.show', $item->id_buku) }}">Detail</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endsection