<!-- resources/views/member/peminjaman/return.blade.php -->
@extends('layouts.member')

@section('title', 'Form Pengembalian Buku')

@section('member-content')
    <div class="p-4 mt-5">
        <div class="card p-3 mt-5">
            <form action="{{ route('member.peminjaman.return.store') }}" method="post">
                @csrf
                <h3>Form Pengembalian Buku</h3>

                <div class="mt-3 d-flex flex-wrap gap-3">
                    <div class="mb-3">
                        <label class="form-label">Id Peminjaman</label>
                        <input type="number" class="form-control" name="id_peminjaman" value="{{ $peminjaman->id }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Id Buku</label>
                        <input type="text" class="form-control" name="id_buku" value="{{ $peminjaman->id_buku }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Judul Buku</label>
                        <input type="text" class="form-control" name="judul" value="{{ $peminjaman->buku->judul ?? '-' }}" readonly>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <div class="mb-3">
                        <label class="form-label">Nisn Siswa</label>
                        <input type="number" class="form-control" name="nisn" value="{{ $peminjaman->nisn }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Siswa</label>
                        <input type="text" class="form-control" name="nama" value="{{ $peminjaman->member->nama ?? '-' }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Id Admin Perpustakaan</label>
                        <input type="number" class="form-control" name="id_admin" value="{{ $peminjaman->id_admin }}" readonly>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-4">
                    <div class="mb-3">
                        <label class="form-label">Tanggal Buku Dipinjam</label>
                        <input type="date" class="form-control" name="tgl_peminjaman" value="{{ $peminjaman->tgl_peminjaman }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tenggat Pengembalian Buku</label>
                        <input type="date" class="form-control" name="tgl_pengembalian" id="tgl_pengembalian" value="{{ $peminjaman->tgl_pengembalian }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Hari Pengembalian Buku</label>
                        <input type="date" class="form-control" name="buku_kembali" id="buku_kembali" value="{{ date('Y-m-d') }}">
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-4">
                    <div class="mb-3">
                        <label class="form-label">Keterlambatan</label>
                        <input type="text" class="form-control" name="keterlambatan" id="keterlambatan" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Denda</label>
                        <input type="number" class="form-control" name="denda" id="denda" readonly>
                    </div>
                </div>

                <a class="btn btn-danger" href="{{ route('member.peminjaman.index') }}">Batal</a>
                <button type="submit" class="btn btn-success" name="kembalikan">Kembalikan</button>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        function hitungDenda() {
            const tglPengembalian = new Date(document.getElementById('tgl_pengembalian').value);
            const bukuKembali = new Date(document.getElementById('buku_kembali').value);
            const keterlambatan = document.getElementById('keterlambatan');
            const denda = document.getElementById('denda');

            if (bukuKembali > tglPengembalian) {
                keterlambatan.value = 'YA';
                denda.value = 10000;
            } else {
                keterlambatan.value = 'TIDAK';
                denda.value = 0;
            }
        }

        document.getElementById('buku_kembali').addEventListener('change', hitungDenda);
        window.onload = hitungDenda;
    </script>
    @endpush
@endsection