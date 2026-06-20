<!-- resources/views/member/denda/payment.blade.php -->
@extends('layouts.member')

@section('title', 'Form Bayar Denda')

@section('member-content')
    <div class="p-4 mt-5">
        <div class="mt-5 card p-3 mb-5">
            <form action="{{ route('member.denda.pay') }}" method="post">
                @csrf
                <h3>Form Bayar Denda</h3>

                <input type="hidden" name="id_pengembalian" value="{{ $denda->id }}">

                <div class="mt-4 mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" name="nama" value="{{ $denda->member->nama ?? '-' }}" readonly>
                </div>

                <div class="d-flex flex-wrap gap-4">
                    <div class="mb-3">
                        <label class="form-label">Buku yang dipinjam</label>
                        <input type="text" class="form-control" name="judul" value="{{ $denda->buku->judul ?? '-' }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tanggal dikembalikan</label>
                        <input type="date" class="form-control" name="buku_kembali" value="{{ $denda->buku_kembali }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Besar Denda</label>
                        <input type="number" class="form-control" name="denda" value="{{ $denda->denda }}" readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Denda yang dibayar</label>
                    <input type="number" class="form-control" name="bayarDenda" required>
                </div>

                <button type="reset" class="btn btn-warning text-light">Reset</button>
                <button type="submit" class="btn btn-success" name="bayar">Bayar</button>
            </form>
        </div>
    </div>
@endsection