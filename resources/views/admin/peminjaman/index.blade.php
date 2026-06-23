@extends('layouts.admin')

@section('title', 'Data Peminjaman')

@section('admin-content')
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

    <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
        <h2><i class="fas fa-book"></i> Data Peminjaman</h2>
        <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Peminjaman
        </a>
    </div>

    <!-- Filter -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua</option>
                        @foreach($statusList as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">NISN</label>
                    <input type="text" name="nisn" class="form-control" placeholder="Cari NISN..." value="{{ request('nisn') }}" onkeyup="if(event.keyCode==13) this.form.submit()">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary w-100">
                        <i class="fas fa-undo"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive mt-3">
        <table class="table table-striped table-hover">
            <thead class="text-center">
                <tr>
                    <th class="bg-primary text-light">No</th>
                    <th class="bg-primary text-light">ID Buku</th>
                    <th class="bg-primary text-light">Judul Buku</th>
                    <th class="bg-primary text-light">NISN</th>
                    <th class="bg-primary text-light">Member</th>
                    <th class="bg-primary text-light">Admin</th>
                    <th class="bg-primary text-light">Tanggal Pinjam</th>
                    <th class="bg-primary text-light">Tenggat</th>
                    <th class="bg-primary text-light">Status</th>
                    <th class="bg-primary text-light">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataPeminjam as $index => $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $item->id_buku }}</td>
                    <td>{{ $item->buku->judul ?? '-' }}</td>
                    <td class="text-center">{{ $item->nisn }}</td>
                    <td>{{ $item->member->nama ?? '-' }}</td>
                    <td>{{ $item->admin->nama_admin ?? '-' }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tgl_peminjaman)->format('d/m/Y') }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tgl_pengembalian)->format('d/m/Y') }}</td>
                    <td class="text-center">
                        @if($item->status == 'Dipinjam')
                            <span class="badge bg-warning text-dark">Dipinjam</span>
                        @else
                            <span class="badge bg-success">Dikembalikan</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.peminjaman.show', $item->id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.peminjaman.edit', $item->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($item->status == 'Dipinjam')
                                <a href="#" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#returnModal{{ $item->id }}">
                                    <i class="fas fa-undo"></i>
                                </a>
                            @endif
                            <form action="{{ route('admin.peminjaman.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-4">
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

<!-- Modal Return untuk setiap peminjaman -->
@foreach($dataPeminjam as $item)
@if($item->status == 'Dipinjam')
<div class="modal fade" id="returnModal{{ $item->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.peminjaman.return', $item->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Pengembalian</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin mengembalikan buku ini?</p>
                    <p><strong>Judul:</strong> {{ $item->buku->judul ?? '-' }}</p>
                    <p><strong>Member:</strong> {{ $item->member->nama ?? '-' }}</p>
                    <div class="mb-3">
                        <label class="form-label">Tanggal Kembali</label>
                        <input type="date" name="buku_kembali" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Kembalikan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach
@endsection