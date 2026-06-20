<!-- resources/views/admin/pengembalian/index.blade.php -->
@extends('layouts.admin')

@section('title', 'Kelola Pengembalian')

@section('admin-content')
    <div class="p-4 mt-5">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <caption>List of Pengembalian</caption>
        <div class="table-responsive mt-3">
            <table class="table table-striped table-hover">
                <thead class="text-center">
                    <tr>
                        <th class="bg-primary text-light">Id Pengembalian</th>
                        <th class="bg-primary text-light">Id Buku</th>
                        <th class="bg-primary text-light">Judul Buku</th>
                        <th class="bg-primary text-light">Kategori</th>
                        <th class="bg-primary text-light">Nisn</th>
                        <th class="bg-primary text-light">Nama Siswa</th>
                        <th class="bg-primary text-light">Kelas</th>
                        <th class="bg-primary text-light">Jurusan</th>
                        <th class="bg-primary text-light">Nama Admin</th>
                        <th class="bg-primary text-light">Tanggal Pengembalian</th>
                        <th class="bg-primary text-light">Keterlambatan</th>
                        <th class="bg-primary text-light">Denda</th>
                        <th class="bg-primary text-light">Delete</th>
                    </tr>
                </thead>
                @foreach($dataPeminjam as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->id_buku }}</td>
                    <td>{{ $item->buku->judul ?? '-' }}</td>
                    <td>{{ $item->buku->kategori ?? '-' }}</td>
                    <td>{{ $item->nisn }}</td>
                    <td>{{ $item->member->nama ?? '-' }}</td>
                    <td>{{ $item->member->kelas ?? '-' }}</td>
                    <td>{{ $item->member->jurusan ?? '-' }}</td>
                    <td>{{ $item->admin->nama_admin ?? '-' }}</td>
                    <td>{{ $item->buku_kembali }}</td>
                    <td>{{ $item->keterlambatan }}</td>
                    <td>{{ $item->denda }}</td>
                    <td>
                        <form action="{{ route('admin.pengembalian.destroy', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data?')">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
@endsection