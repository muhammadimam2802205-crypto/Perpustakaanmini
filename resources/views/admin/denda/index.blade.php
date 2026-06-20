<!-- resources/views/admin/denda/index.blade.php -->
@extends('layouts.admin')

@section('title', 'Kelola Denda')

@section('admin-content')
    <div class="p-4 mt-5">
        <caption>List of Denda</caption>
        <div class="table-responsive mt-3">
            <table class="table table-striped table-hover">
                <thead class="text-center">
                    <tr>
                        <th class="bg-primary text-light">Id Buku</th>
                        <th class="bg-primary text-light">Judul Buku</th>
                        <th class="bg-primary text-light">Nisn</th>
                        <th class="bg-primary text-light">Nama Siswa</th>
                        <th class="bg-primary text-light">Jurusan</th>
                        <th class="bg-primary text-light">Nama Admin</th>
                        <th class="bg-primary text-light">Hari Pengembalian</th>
                        <th class="bg-primary text-light">Keterlambatan</th>
                        <th class="bg-primary text-light">Denda</th>
                    </tr>
                </thead>
                @foreach($dataDenda as $item)
                <tr>
                    <td>{{ $item->id_buku }}</td>
                    <td>{{ $item->buku->judul ?? '-' }}</td>
                    <td>{{ $item->nisn }}</td>
                    <td>{{ $item->member->nama ?? '-' }}</td>
                    <td>{{ $item->member->jurusan ?? '-' }}</td>
                    <td>{{ $item->admin->nama_admin ?? '-' }}</td>
                    <td>{{ $item->buku_kembali }}</td>
                    <td>{{ $item->keterlambatan }}</td>
                    <td>{{ $item->denda }}</td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
@endsection