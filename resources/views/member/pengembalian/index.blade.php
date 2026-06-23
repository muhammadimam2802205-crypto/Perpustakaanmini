@extends('layouts.member')

@section('title', 'Riwayat Pengembalian')

@section('member-content')
<div class="p-4 mt-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mt-5 alert alert-success" role="alert">
        <i class="fas fa-undo-alt"></i> Riwayat Pengembalian Buku Anda - 
        <span class="fw-bold text-capitalize">{{ session('member.nama') }}</span>
    </div>

    <div class="table-responsive mt-3">
        <table class="table table-striped table-hover">
            <thead class="text-center">
                <tr>
                    <th class="bg-success text-light">No</th>
                    <th class="bg-success text-light">ID Buku</th>
                    <th class="bg-success text-light">Judul Buku</th>
                    <th class="bg-success text-light">Tanggal Kembali</th>
                    <th class="bg-success text-light">Keterlambatan</th>
                    <th class="bg-success text-light">Denda</th>
                    <th class="bg-success text-light">Status Denda</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataPengembalian as $index => $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $item->id_buku }}</td>
                    <td>{{ $item->buku->judul ?? 'Buku tidak ditemukan' }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->buku_kembali)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        @if($item->keterlambatan == 'YA')
                            <span class="badge bg-danger">YA</span>
                        @else
                            <span class="badge bg-success">TIDAK</span>
                        @endif
                    </td>
                    <td class="text-center">Rp {{ number_format($item->denda, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if($item->status_denda == 'Lunas')
                            <span class="badge bg-success">Lunas</span>
                        @else
                            <span class="badge bg-danger">Belum Lunas</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <div class="text-muted">
                            <i class="fas fa-inbox fa-3x d-block mb-2"></i>
                            <p>Belum ada data pengembalian</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection