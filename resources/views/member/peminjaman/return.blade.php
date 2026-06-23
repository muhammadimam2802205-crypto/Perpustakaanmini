@extends('layouts.member')

@section('title', 'Form Pengembalian Buku')

@section('member-content')
<div class="p-4 mt-5">
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card p-3 mt-5">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-undo-alt"></i> Form Pengembalian Buku</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('member.peminjaman.return.store') }}" method="post" id="formReturn">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">ID Peminjaman</label>
                            <input type="number" class="form-control" name="id_peminjaman" value="{{ $peminjaman->id }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">ID Buku</label>
                            <input type="text" class="form-control" name="id_buku" value="{{ $peminjaman->id_buku }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">NISN</label>
                            <input type="number" class="form-control" name="nisn" value="{{ $peminjaman->nisn }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Siswa</label>
                            <input type="text" class="form-control" name="nama" value="{{ $peminjaman->member->nama ?? '-' }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">ID Admin</label>
                            <input type="number" class="form-control" name="id_admin" value="{{ $peminjaman->id_admin }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Pinjam</label>
                            <input type="date" class="form-control" name="tgl_peminjaman" value="{{ $peminjaman->tgl_peminjaman }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tenggat Kembali</label>
                            <input type="date" class="form-control" name="tgl_pengembalian" id="tgl_pengembalian" value="{{ $peminjaman->tgl_pengembalian }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Kembali <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" name="buku_kembali" id="buku_kembali" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterlambatan</label>
                            <input type="text" class="form-control" name="keterlambatan" id="keterlambatan" readonly>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Denda (Rp)</label>
                            <input type="number" class="form-control" name="denda" id="denda" readonly>
                        </div>
                    </div>
                </div>

                <div class="alert alert-warning" id="infoDenda" style="display: none;">
                    <i class="fas fa-exclamation-triangle"></i> 
                    <strong>Perhatian!</strong> Anda terkena denda sebesar Rp 10.000 karena terlambat mengembalikan buku.
                </div>

                <div class="d-flex gap-2 mt-3">
                    <a class="btn btn-danger" href="{{ route('member.peminjaman.index') }}">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-success" name="kembalikan">
                        <i class="fas fa-check"></i> Kembalikan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function hitungDenda() {
    const tglPengembalian = new Date(document.getElementById('tgl_pengembalian').value);
    const bukuKembali = new Date(document.getElementById('buku_kembali').value);
    const keterlambatan = document.getElementById('keterlambatan');
    const denda = document.getElementById('denda');
    const infoDenda = document.getElementById('infoDenda');

    tglPengembalian.setHours(0, 0, 0, 0);
    bukuKembali.setHours(0, 0, 0, 0);

    if (bukuKembali > tglPengembalian) {
        keterlambatan.value = 'YA';
        denda.value = 10000;
        infoDenda.style.display = 'block';
    } else {
        keterlambatan.value = 'TIDAK';
        denda.value = 0;
        infoDenda.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('buku_kembali').addEventListener('change', hitungDenda);
    hitungDenda();
});
</script>
@endpush
@endsection