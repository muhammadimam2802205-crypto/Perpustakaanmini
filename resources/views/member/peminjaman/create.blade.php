<!-- resources/views/member/peminjaman/create.blade.php -->
@extends('layouts.member')

@section('title', 'Form Pinjam Buku')

@section('member-content')
    <div class="p-4 mt-5">
        <h2 class="mt-5">Form Peminjaman Buku</h2>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Data Buku -->
        <div class="card">
            <h5 class="card-header">Data Lengkap Buku</h5>
            <div class="card-body d-flex flex-wrap gap-5 justify-content-center">
                <p class="card-text">
                    <img src="{{ asset('imgDB/' . $buku->cover) }}" width="180px" height="185px" style="border-radius: 5px;">
                </p>
                <form>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Id Buku</span>
                        <input type="text" class="form-control" value="{{ $buku->id_buku }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Kategori</span>
                        <input type="text" class="form-control" value="{{ $buku->kategori }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Judul</span>
                        <input type="text" class="form-control" value="{{ $buku->judul }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Pengarang</span>
                        <input type="text" class="form-control" value="{{ $buku->pengarang }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Penerbit</span>
                        <input type="text" class="form-control" value="{{ $buku->penerbit }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Tahun Terbit</span>
                        <input type="date" class="form-control" value="{{ $buku->tahun_terbit }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Jumlah Halaman</span>
                        <input type="number" class="form-control" value="{{ $buku->jumlah_halaman }}" readonly>
                    </div>
                    <div class="form-floating">
                        <textarea class="form-control" style="height: 100px" readonly>{{ $buku->buku_deskripsi }}</textarea>
                        <label>Deskripsi Buku</label>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Member -->
        <div class="card mt-4">
            <h5 class="card-header">Data Lengkap Siswa</h5>
            <div class="card-body d-flex flex-wrap gap-4 justify-content-center">
                <p><img src="{{ asset('assets/memberLogo.png') }}" width="150px"></p>
                <form>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Nisn</span>
                        <input type="number" class="form-control" value="{{ $dataSiswa['nisn'] }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Kode Member</span>
                        <input type="text" class="form-control" value="{{ $dataSiswa['kode_member'] }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Nama</span>
                        <input type="text" class="form-control" value="{{ $dataSiswa['nama'] }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Jenis Kelamin</span>
                        <input type="text" class="form-control" value="{{ $dataSiswa['jenis_kelamin'] }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Kelas</span>
                        <input type="text" class="form-control" value="{{ $dataSiswa['kelas'] }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Jurusan</span>
                        <input type="text" class="form-control" value="{{ $dataSiswa['jurusan'] }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">No Tlp</span>
                        <input type="text" class="form-control" value="{{ $dataSiswa['no_tlp'] }}" readonly>
                    </div>
                    <div class="input-group mb-3">
                        <span class="input-group-text">Tanggal Daftar</span>
                        <input type="date" class="form-control" value="{{ $dataSiswa['tgl_pendaftaran'] }}" readonly>
                    </div>
                </form>
            </div>
        </div>

        <div class="alert alert-danger mt-4" role="alert">
            Silahkan periksa kembali data diatas, pastikan sudah benar sebelum meminjam buku!. jika ada kesalahan data harap hubungi admin
        </div>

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
                    <select name="id_admin" class="form-select" required>
                        <option selected>Pilih id admin</option>
                        @foreach($admin as $item)
                            <option value="{{ $item->id }}">{{ $item->id }} - {{ $item->nama_admin }}</option>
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

                    <a class="btn btn-danger" href="{{ route('member.buku.index') }}">Batal</a>
                    <button type="submit" class="btn btn-success">Pinjam</button>
                </form>
            </div>
        </div>

        <div class="alert alert-danger mt-4" role="alert">
            <span class="fw-bold">Catatan :</span> Setiap keterlambatan pada pengembalian buku akan dikenakan sanksi berupa denda.
        </div>
    </div>

    @push('scripts')
    <script>
        function setReturnDate() {
            let borrowDate = new Date(document.getElementById("tgl_peminjaman").value);
            let returnDate = new Date(borrowDate);
            returnDate.setDate(borrowDate.getDate() + 7);
            let formattedDate = returnDate.toISOString().split('T')[0];
            document.getElementById("tgl_pengembalian").value = formattedDate;
        }
        
        document.getElementById("tgl_peminjaman").addEventListener("change", setReturnDate);
    </script>
    @endpush
@endsection