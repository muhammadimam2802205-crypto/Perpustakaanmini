@extends('layouts.member')

@section('title', 'Form Pinjam Buku')

@section('member-content')
<div class="p-4 mt-5">
    <h2 class="mt-5">Form Peminjaman Buku</h2>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-book"></i> Detail Peminjaman</h5>
        </div>

        <div class="card-body">
            <div class="alert alert-info">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Judul Buku:</strong> {{ $buku->judul }}
                    </div>
                    <div class="col-md-3">
                        <strong>Stok:</strong> 
                        <span class="badge {{ $buku->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                            {{ $buku->stok }}
                        </span>
                    </div>
                    <div class="col-md-3">
                        <strong>Status:</strong>
                        <span class="badge {{ $buku->status == 'Tersedia' ? 'bg-success' : 'bg-danger' }}">
                            {{ $buku->status }}
                        </span>
                    </div>
                </div>
            </div>

            <form action="{{ route('member.peminjaman.store') }}" method="post">
                @csrf

                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-hashtag"></i> ID Buku</span>
                    <input type="text" name="id_buku" class="form-control" value="{{ $buku->id_buku }}" readonly>
                </div>

<<<<<<< HEAD
        <!-- Form Pinjam -->
        <div class="card mt-4">
            <h5 class="card-header">Form Pinjam Buku</h5>
            <div class="card-body">
                <form action="{{ route('member.peminjaman.store') }}" method="post">
                    @csrf
                    <div class="input-group mb-3">
                        <span class="input-group-text">Id Buku</span>
                        <input type="text" name="id_buku" class="form-control" value="{{ $buku->id_buku }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Nisn</span>
                        <input type="number" name="nisn" class="form-control" value="{{ $dataSiswa['nisn'] }}" readonly>
                    </div>
                    <select name="id_admin" required>
    <option value="">Pilih id admin</option>

    @foreach($admin as $a)
        <option value="{{ $a->id_admin }}">
            {{ $a->nama }}
        </option>
    @endforeach
</select>
                    <div class="input-group mb-3 mt-3">
                        <span class="input-group-text">Tanggal pinjam</span>
                        <input type="date" name="tgl_peminjaman" class="form-control" id="tgl_peminjaman" required>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Tenggat Pengembalian</span>
                        <input type="date" name="tgl_pengembalian" class="form-control" id="tgl_pengembalian" readonly>
                    </div>
=======
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-id-card"></i> NISN</span>
                    <input type="number" name="nisn" class="form-control" value="{{ $dataSiswa['nisn'] }}" readonly>
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-user"></i> Nama</span>
                    <input type="text" class="form-control" value="{{ $dataSiswa['nama'] }}" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-user-tie"></i> Pilih Admin</label>
                    <select name="id_admin" class="form-select" required>
                        <option value="" disabled selected>-- Pilih Admin --</option>
                        @foreach($admin as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->id }} - {{ $item->nama_admin }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_admin')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
>>>>>>> 029c111815dd29acacde984e8f0a45c745e2ac98

                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-calendar-plus"></i> Tanggal Pinjam</span>
                    <input type="date" name="tgl_peminjaman" class="form-control" id="tgl_peminjaman" value="{{ date('Y-m-d') }}" required>
                    @error('tgl_peminjaman')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-calendar-check"></i> Tenggat Pengembalian</span>
                    <input type="date" name="tgl_pengembalian" class="form-control" id="tgl_pengembalian" readonly>
                    @error('tgl_pengembalian')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Durasi Peminjaman: 7 hari</strong>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('member.buku.index') }}" class="btn btn-danger">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success" {{ $buku->stok <= 0 ? 'disabled' : '' }}>
                        <i class="fas fa-check"></i> 
                        {{ $buku->stok > 0 ? 'Pinjam Buku' : 'Stok Habis' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tglPeminjaman = document.getElementById("tgl_peminjaman");
    const tglPengembalian = document.getElementById("tgl_pengembalian");

    function hitungTenggat() {
        let borrowDate = new Date(tglPeminjaman.value);
        let returnDate = new Date(borrowDate);
        returnDate.setDate(returnDate.getDate() + 7);
        tglPengembalian.value = returnDate.toISOString().split('T')[0];
    }

    hitungTenggat();
    tglPeminjaman.addEventListener("change", hitungTenggat);
});
</script>
@endpush
@endsection