<!-- resources/views/member/dashboard.blade.php -->
@extends('layouts.member')

@section('title', 'Member Dashboard')

@section('member-content')
    <h1 class="mt-5 fw-bold">Dashboard - <span class="fs-4 text-secondary">{{ $day }} {{ $dayOfMonth }} {{ $month }} {{ $year }}</span></h1>
    
    <div class="alert alert-success" role="alert">
        Selamat datang member - <span class="text-capitalize fw-bold">{{ $memberName }}</span> di Dashboard CuyPerpus
    </div>

    <div class="mt-3 p-3">
        <div class="mt-2 mb-4">
            <h3 class="mb-3">Layanan Perpustakaan yang tersedia</h3>
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <div class="cardImg">
                <a href="{{ route('member.buku.index') }}">
                    <img src="{{ asset('assets/dashboardCardMember/daftarBuku.png') }}" style="max-width: 100%;" width="600px">
                </a>
            </div>
            <div class="cardImg">
                <a href="{{ route('member.peminjaman.index') }}">
                    <img src="{{ asset('assets/dashboardCardMember/peminjaman.png') }}" style="max-width: 100%;" width="600px">
                </a>
            </div>
            <div class="cardImg">
                <a href="{{ route('member.pengembalian.index') }}">
                    <img src="{{ asset('assets/dashboardCardMember/pengembalian.png') }}" style="max-width: 100%;" width="600px">
                </a>
            </div>
            <div class="cardImg">
                <a href="{{ route('member.denda.index') }}">
                    <img src="{{ asset('assets/dashboardCardMember/denda.png') }}" style="max-width: 100%;" width="600px">
                </a>
            </div>
        </div>
    </div>
@endsection