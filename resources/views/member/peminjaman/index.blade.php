@extends('layouts.member')

@section('title', 'Transaksi Peminjaman')

@section('member-content')
<div class="p-4 mt-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mt-5 alert alert-primary" role="alert">
        <i class="fas fa-book"></i> Riwayat transaksi Peminjaman Buku Anda - 
        <span class="fw-bold text-capitalize">{{ session('member.nama') }}</span>
    </div>

    <div class="table-responsive mt-3">
        <table class="table table-striped table-hover">
            <thead class="text-center">
                <tr>
                    <th class="bg-primary text-light">No</th>
                    <th class="bg-primary text-light">ID Buku</th>
                    <th class="bg-primary text-light">Judul Buku</th>
                    <th class="bg-primary text-light">Tanggal Pinjam</th>
                    <th class="bg-primary text-light">Tenggat Kembali</th>
                    <th class="bg-primary text-light">Status</th>
                    <th class="bg-primary text-light">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataPinjam as $index => $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $item->id_buku }}</td>
                    <td>{{ $item->buku->judul ?? 'Buku tidak ditemukan' }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tgl_peminjaman)->format('d/m/Y') }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tgl_pengembalian)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        @if($item->status == 'Dipinjam')
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-spinner fa-spin"></i> Dipinjam
                            </span>
                        @else
                            <span class="badge bg-success">
                                <i class="fas fa-check"></i> Dikembalikan
                            </span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($item->status == 'Dipinjam')
                            <a class="btn btn-success btn-sm" href="{{ route('member.peminjaman.return', $item->id) }}">
                                <i class="fas fa-undo"></i> Kembalikan
                            </a>
                        @else
                            <span class="text-muted">
                                <i class="fas fa-check-circle text-success"></i> Selesai
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <div class="text-muted">
                            <i class="fas fa-inbox fa-3x d-block mb-2"></i>
                            <p>Tidak ada data peminjaman</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection