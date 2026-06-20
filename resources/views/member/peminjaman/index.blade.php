<!-- resources/views/member/peminjaman/index.blade.php -->
@extends('layouts.member')

@section('title', 'Transaksi Peminjaman')

@section('member-content')
    <div class="p-4 mt-5">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="mt-5 alert alert-primary" role="alert">
            Riwayat transaksi Peminjaman Buku Anda - <span class="fw-bold text-capitalize">{{ session('member.nama') }}</span>
        </div>

        <div class="table-responsive mt-3">
            <table class="table table-striped table-hover">
                <thead class="text-center">
                    <tr>
                        <th class="bg-primary text-light">Id Peminjaman</th>
                        <th class="bg-primary text-light">Id Buku</th>
                        <th class="bg-primary text-light">Judul Buku</th>
                        <th class="bg-primary text-light">Nisn</th>
                        <th class="bg-primary text-light">Nama</th>
                        <th class="bg-primary text-light">Nama Admin</th>
                        <th class="bg-primary text-light">Tanggal Peminjaman</th>
                        <th class="bg-primary text-light">Tanggal Pengembalian</th>
                        <th class="bg-primary text-light">Aksi</th>
                    </tr>
                </thead>
                @foreach($dataPinjam as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->id_buku }}</td>
                    <td>{{ $item->buku->judul ?? '-' }}</td>
                    <td>{{ $item->nisn }}</td>
                    <td>{{ $item->member->nama ?? '-' }}</td>
                    <td>{{ $item->admin->nama_admin ?? '-' }}</td>
                    <td>{{ $item->tgl_peminjaman }}</td>
                    <td>{{ $item->tgl_pengembalian }}</td>
                    <td>
                        <a class="btn btn-success" href="{{ route('member.peminjaman.return', $item->id) }}">Kembalikan</a>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
@endsection