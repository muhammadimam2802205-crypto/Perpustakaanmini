<!-- resources/views/admin/dashboard.blade.php -->
@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('admin-content')
    <h1 class="mt-5 fw-bold">Dashboard - <span class="fs-4 text-secondary">{{ $day }} {{ $dayOfMonth }} {{ $month }} {{ $year }}</span></h1>
    
    <div class="alert alert-success" role="alert">
        Selamat datang admin - <span class="fw-bold text-capitalize">{{ $adminName }}</span> di Dashboard CuyPerpus
    </div>

    <div class="mt-4 p-3">
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <div class="cardImg">
                <a href="{{ route('admin.member.index') }}">
                    <img src="{{ asset('assets/dashboardCardMember/member.png') }}" style="max-width: 100%;" width="600px">
                </a>
            </div>
            <div class="cardImg">
                <a href="{{ route('admin.buku.index') }}">
                    <img src="{{ asset('assets/dashboardCardMember/bukuAdmin.png') }}" style="max-width: 100%;" width="600px">
                </a>
            </div>
            <div class="cardImg">
                <a href="{{ route('admin.peminjaman.index') }}">
                    <img src="{{ asset('assets/dashboardCardMember/peminjaman.png') }}" style="max-width: 100%;" width="600px">
                </a>
            </div>
            <div class="cardImg">
                <a href="{{ route('admin.pengembalian.index') }}">
                    <img src="{{ asset('assets/dashboardCardMember/pengembalianAdmin.png') }}" style="max-width: 100%;" width="600px">
                </a>
            </div>
            <div class="cardImg">
                <a href="{{ route('admin.denda.index') }}">
                    <img src="{{ asset('assets/dashboardCardMember/denda.png') }}" style="max-width: 100%;" width="600px">
                </a>
            </div>
        </div>
    </div>
@endsection