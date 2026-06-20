<!-- resources/views/auth/admin/login.blade.php -->
@extends('layouts.app')

@section('title', 'Sign In Admin')

@section('content')
<div class="container">
    <div class="card p-2 mt-5">
        <div class="position-absolute top-0 start-50 translate-middle">
            <img src="{{ asset('assets/adminLogo.png') }}" alt="adminLogo" width="85px">
        </div>
        <h1 class="pt-5 text-center fw-bold">Sign In</h1>
        <hr>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.login') }}" method="post" class="row g-3 p-4">
            @csrf
            <label class="form-label">Nama Lengkap</label>
            <div class="input-group mt-0">
                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                <input type="text" class="form-control" name="nama_admin" required>
            </div>

            <label class="form-label">Password</label>
            <div class="input-group mt-0">
                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                <input type="password" class="form-control" name="password" required>
            </div>

            <div class="col-12">
                <button class="btn btn-primary" type="submit" name="signIn">Sign In</button>
                <a class="btn btn-success" href="{{ url('/') }}">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection