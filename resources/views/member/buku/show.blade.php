<!-- resources/views/member/buku/show.blade.php -->
@extends('layouts.member')

@section('title', 'Detail Buku')

@section('member-content')
    <div class="p-4 mt-5">
        <h2 class="mt-5">Detail Buku</h2>
        <div class="d-flex justify-content-center">
            <div class="card" style="width: 18rem;">
                <img src="{{ asset('imgDB/' . $buku->cover) }}" class="card-img-top" alt="coverBuku" height="250px">
                <div class="card-body">
                    <h5 class="card-title">{{ $buku->judul }}</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Id Buku : {{ $buku->id_buku }}</li>
                    <li class="list-group-item">Kategori : {{ $buku->kategori }}</li>
                    <li class="list-group-item">Pengarang : {{ $buku->pengarang }}</li>
                    <li class="list-group-item">Penerbit : {{ $buku->penerbit }}</li>
                    <li class="list-group-item">Tahun terbit : {{ $buku->tahun_terbit }}</li>
                    <li class="list-group-item">Jumlah halaman : {{ $buku->jumlah_halaman }}</li>
                    <li class="list-group-item">Deskripsi buku : {{ $buku->buku_deskripsi }}</li>
                </ul>
                <div class="card-body">
                    <a href="{{ route('member.buku.index') }}" class="btn btn-danger">Batal</a>
                    <a href="{{ route('member.peminjaman.create', $buku->id_buku) }}" class="btn btn-success">Pinjam</a>
                </div>
            </div>
        </div>
    </div>
@endsection