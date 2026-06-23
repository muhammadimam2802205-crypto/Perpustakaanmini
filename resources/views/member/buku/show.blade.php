<!-- resources/views/member/buku/show.blade.php -->
@extends('layouts.member')

@section('title', 'Detail Buku')

@section('member-content')
    <div class="p-4 mt-5">
        <h2 class="mt-5">Detail Buku</h2>
        <div class="d-flex justify-content-center">
            <div class="card" style="width: 18rem;">
                <img src="{{ asset('imgDB/' . $buku->cover) }}" class="card-img-top" alt="coverBuku" height="250px">
                <div class="card-body">
                    <h5 class="card-title">{{ $buku->judul }}</h5>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Id Buku : {{ $buku->id_buku }}</li>
                    <li class="list-group-item">Kategori : {{ $buku->kategori }}</li>
                    <li class="list-group-item">Pengarang : {{ $buku->pengarang }}</li>
                    <li class="list-group-item">Penerbit : {{ $buku->penerbit }}</li>
                    <li class="list-group-item">Tahun terbit : {{ $buku->tahun_terbit }}</li>
                    <li class="list-group-item">Jumlah halaman : {{ $buku->jumlah_halaman }}</li>
                    <li class="list-group-item">Deskripsi buku : {{ $buku->buku_deskripsi }}</li>
                </ul>
                <div class="card-body">
                    <a href="{{ route('member.buku.index') }}" class="btn btn-danger">Batal</a>
                    <a href="{{ route('member.peminjaman.create', $buku->id_buku) }}" class="btn btn-success">Pinjam</a>
                </div>
            </div>
        </div>

        <!-- ===== TAMBAHAN: Status, Riwayat, Denda ===== -->
        @php
            use App\Models\Peminjaman;
            use App\Models\Pengembalian;

            // Status ketersediaan (cek stok)
            $stok = $buku->stok ?? 0;
            $tersedia = $stok > 0;

            // Riwayat peminjaman
            $riwayat = Peminjaman::with(['member'])
                ->where('id_buku', $buku->id_buku)
                ->orderBy('tanggal_pinjam', 'desc')
                ->get();

            // Total denda terkait buku ini (dari tabel pengembalian)
            $totalDenda = Pengembalian::where('id_buku', $buku->id_buku)->sum('denda');
        @endphp

        <div class="mt-5">
            <div class="row">
                <div class="col-md-12">
                    <h4>Status Ketersediaan</h4>
                    <p>
                        @if($tersedia)
                            <span class="badge bg-success">Tersedia (Stok: {{ $stok }})</span>
                        @else
                            <span class="badge bg-danger">Tidak Tersedia</span>
                        @endif
                    </p>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <h4>Riwayat Peminjaman</h4>
                    @if($riwayat->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Nama Peminjam</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Tanggal Kembali</th>
                                        <th>Status</th>
                                        <th>Denda</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($riwayat as $pinjam)
                                        @php
                                            $status = 'Dipinjam';
                                            if ($pinjam->tanggal_kembali) {
                                                $status = 'Dikembalikan';
                                            } elseif ($pinjam->tanggal_pinjam && now()->greaterThan(\Carbon\Carbon::parse($pinjam->tanggal_pinjam)->addDays(7))) {
                                                $status = 'Terlambat';
                                            }
                                            // Ambil denda dari relasi atau kolom
                                            $denda = 0;
                                            if (isset($pinjam->pengembalian)) {
                                                $denda = $pinjam->pengembalian->denda ?? 0;
                                            } elseif (isset($pinjam->denda)) {
                                                $denda = $pinjam->denda;
                                            }
                                        @endphp
                                        <tr>
                                            <td>{{ $pinjam->member->nama ?? '-' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d-m-Y') }}</td>
                                            <td>{{ $pinjam->tanggal_kembali ? \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d-m-Y') : '-' }}</td>
                                            <td>
                                                <span class="badge 
                                                    @if($status == 'Dipinjam') bg-primary
                                                    @elseif($status == 'Dikembalikan') bg-success
                                                    @else bg-danger
                                                    @endif
                                                ">{{ $status }}</span>
                                            </td>
                                            <td>Rp {{ number_format($denda, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">Belum ada riwayat peminjaman untuk buku ini.</p>
                    @endif
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <h4>Informasi Denda Terkait</h4>
                    <p>Total denda yang pernah dikenakan untuk buku ini: <strong>Rp {{ number_format($totalDenda, 0, ',', '.') }}</strong></p>
                </div>
            </div>
        </div>
        <!-- ===== AKHIR TAMBAHAN ===== -->
    </div>
@endsection