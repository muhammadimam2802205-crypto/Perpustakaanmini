<!-- resources/views/layouts/member.blade.php -->
@extends('layouts.app')

@section('content')
    <!-- Navbar -->
    <nav class="navbar fixed-top bg-body-tertiary shadow-sm">
        <div class="container-fluid p-3">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('assets/logoNav.png') }}" alt="logo" width="120px">
            </a>
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <img src="{{ asset('assets/memberLogo.png') }}" alt="memberLogo" width="40px">
                </button>
                <ul style="margin-left: -7rem;" class="dropdown-menu position-absolute mt-2 p-2">
                    <li>
                        <a class="dropdown-item text-center" href="#">
                            <img src="{{ asset('assets/memberLogo.png') }}" alt="memberLogo" width="30px">
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item text-center text-secondary" href="#">
                            <span class="text-capitalize">{{ session('member.nama') }}</span>
                        </a>
                        <a class="dropdown-item text-center mb-2" href="#">Siswa</a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-center p-2 bg-danger text-light rounded">
                                Sign Out <i class="fa-solid fa-right-to-bracket"></i>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Sidebar + Main Content -->
    <div class="container-fluid mt-5 pt-4">
        <div class="row">
            <!-- Sidebar -->
            <aside class="col-md-3 col-lg-2 d-md-block bg-light sidebar shadow-sm" style="min-height: 100vh; padding-top: 20px;">
                <div class="position-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('member.dashboard') ? 'active fw-bold text-primary' : '' }}" 
                               href="{{ route('member.dashboard') }}">
                                <i class="fas fa-home"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('member.buku.*') ? 'active fw-bold text-primary' : '' }}" 
                               href="{{ route('member.buku.index') }}">
                                <i class="fas fa-book"></i> Daftar Buku
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('member.peminjaman.*') ? 'active fw-bold text-primary' : '' }}" 
                               href="{{ route('member.peminjaman.index') }}">
                                <i class="fas fa-hand-holding"></i> Peminjaman
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('member.pengembalian.*') ? 'active fw-bold text-primary' : '' }}" 
                               href="{{ route('member.pengembalian.index') }}">
                                <i class="fas fa-undo-alt"></i> Pengembalian
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('member.denda.*') ? 'active fw-bold text-primary' : '' }}" 
                               href="{{ route('member.denda.index') }}">
                                <i class="fas fa-coins"></i> Denda
                            </a>
                        </li>
                    </ul>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 ms-sm-auto px-md-4">
                @yield('member-content')
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="shadow-lg bg-subtle p-3">
        <div class="container-fluid d-flex justify-content-between">
            <p class="mt-2">Created by <span class="text-primary">Mangandaralam Sakti</span> © 2023</p>
            <p class="mt-2">versi 1.0</p>
        </div>
    </footer>
@endsection