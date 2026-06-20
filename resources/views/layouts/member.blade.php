<!-- resources/views/layouts/member.blade.php -->
@extends('layouts.app')

@section('content')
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

    <div class="mt-5 p-4">
        @yield('member-content')
    </div>

    <footer class="shadow-lg bg-subtle p-3">
        <div class="container-fluid d-flex justify-content-between">
            <p class="mt-2">Created by <span class="text-primary">Mangandaralam Sakti</span> © 2023</p>
            <p class="mt-2">versi 1.0</p>
        </div>
    </footer>
@endsection