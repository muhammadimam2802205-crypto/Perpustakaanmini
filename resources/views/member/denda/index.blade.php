<!-- resources/views/member/denda/index.blade.php -->
@extends('layouts.member')

@section('title', 'Transaksi Denda')

@section('member-content')
    <div class="p-4 mt-5">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="mt-5 alert alert-primary" role="alert">
            Riwayat transaksi Denda Anda - <span class="fw-bold text-capitalize">{{ session('member.nama') }}</span>
        </div>

        <!-- Total Seluruh Denda -->
        @php
            $totalDenda = $dataDenda->sum('denda');
        @endphp
        <div class="alert alert-info">
            <strong>Total Seluruh Denda: </strong> Rp {{ number_format($totalDenda, 0, ',', '.') }}
        </div>

        <div class="table-responsive mt-3">
            <table class="table table-striped table-hover">
                <thead class="text-center">
                    <tr>
                        <th class="bg-primary text-light">Judul Buku</th>
                        <th class="bg-primary text-light">Jumlah Denda</th>
                        <th class="bg-primary text-light">Status</th>
                        <th class="bg-primary text-light">Tanggal</th>
                        <th class="bg-primary text-light">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataDenda as $item)
                        <tr>
                            <td>{{ $item->buku->judul ?? '-' }}</td>
                            <td>Rp {{ number_format($item->denda, 0, ',', '.') }}</td>
                            <td>
                                @if($item->denda > 0)
                                    <span class="badge bg-warning text-dark">Belum Lunas</span>
                                @else
                                    <span class="badge bg-success">Lunas</span>
                                @endif
                            </td>
                            <td>{{ $item->buku_kembali ? \Carbon\Carbon::parse($item->buku_kembali)->format('d-m-Y') : '-' }}</td>
                            <td>
                                @if($item->denda > 0)
                                    <a class="btn btn-success btn-sm" href="{{ route('member.denda.payment', $item->id) }}">Bayar</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data denda.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection