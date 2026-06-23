@extends('layouts.admin')

@section('title', 'Data Pengembalian')

@section('admin-content')
<div class="p-4 mt-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="mt-5 mb-3">
        <h2><i class="fas fa-undo-alt"></i> Data Pengembalian</h2>
    </div>

    <!-- Filter -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status Denda</label>
                    <select name="status_denda" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua</option>
                        @foreach($statusDendaList as $status)
                            <option value="{{ $status }}" {{ request('status_denda') == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">NISN</label>
                    <input type="text" name="nisn" class="form-control" placeholder="Cari NISN..." value="{{ request('nisn') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <a href="{{ route('admin.pengembalian.index') }}" class="btn btn-secondary w-100">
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
                    <th class="bg-success text-light">No</th>
                    <th class="bg-success text-light">ID Peminjaman</th>
                    <th class="bg-success text-light">ID Buku</th>
                    <th class="bg-success text-light">Judul Buku</th>
                    <th class="bg-success text-light">NISN</th>
                    <th class="bg-success text-light">Member</th>
                    <th class="bg-success text-light">Tanggal Kembali</th>
                    <th class="bg-success text-light">Keterlambatan</th>
                    <th class="bg-success text-light">Denda</th>
                    <th class="bg-success text-light">Status Denda</th>
                    <th class="bg-success text-light">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataPengembalian as $index => $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $item->id_peminjaman }}</td>
                    <td class="text-center">{{ $item->id_buku }}</td>
                    <td>{{ $item->buku->judul ?? '-' }}</td>
                    <td class="text-center">{{ $item->nisn }}</td>
                    <td>{{ $item->member->nama ?? '-' }}</td>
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
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.pengembalian.show', $item->id) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.pengembalian.edit', $item->id) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.pengembalian.destroy', $item->id) }}" method="POST" class="d-inline">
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
                    <td colspan="11" class="text-center py-4">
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