<!-- resources/views/auth/member/register.blade.php -->
@extends('layouts.app')

@section('title', 'Sign Up Member')

@section('content')
<div class="container">
    <div class="card p-2 mt-5">
        <div class="position-absolute top-0 start-50 translate-middle">
            <img src="{{ asset('assets/memberLogo.png') }}" alt="memberLogo" width="85px">
        </div>
        <h1 class="pt-5 text-center fw-bold">Sign Up</h1>
        <hr>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('member.register') }}" method="post" class="row g-3 p-4">
            @csrf

            <label class="form-label">Nisn</label>
            <div class="input-group mt-0">
                <span class="input-group-text"><i class="fa-solid fa-hashtag"></i></span>
                <input type="number" class="form-control" name="nisn" required>
            </div>

            <label class="form-label">Kode Member</label>
            <div class="input-group mt-0">
                <input type="text" class="form-control" name="kode_member" required>
            </div>

            <label class="form-label">Nama Lengkap</label>
            <div class="input-group mt-0">
                <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                <input type="text" class="form-control" name="nama" required>
            </div>

            <label class="form-label">Password</label>
            <div class="input-group mt-0">
                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                <input type="password" class="form-control" name="password" required>
            </div>

            <label class="form-label">Confirm Password</label>
            <div class="input-group mt-0">
                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                <input type="password" class="form-control" name="confirmPw" required>
            </div>

            <div class="col input-group mb-2">
                <label class="input-group-text">Gender</label>
                <select class="form-select" name="jenis_kelamin">
                    <option>Choose</option>
                    <option value="Laki laki">Laki laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="col input-group mb-2">
                <label class="input-group-text">Kelas</label>
                <select class="form-select" name="kelas">
                    <option>Choose</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                    <option value="XIII">XIII</option>
                </select>
            </div>

            <div class="input-group mb-2">
                <label class="input-group-text">Jurusan</label>
                <select class="form-select" name="jurusan">
                    <option>Choose</option>
                    @foreach($jurusan as $j)
                        <option value="{{ $j }}">{{ $j }}</option>
                    @endforeach
                </select>
            </div>

            <label class="form-label">No Telepon</label>
            <div class="input-group mt-0">
                <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                <input type="number" class="form-control" name="no_tlp" required>
            </div>

            <label class="form-label">Tanggal Pendaftaran</label>
            <div class="input-group mt-0">
                <span class="input-group-text"><i class="fa-solid fa-calendar-days"></i></span>
                <input type="date" class="form-control" name="tgl_pendaftaran" required>
            </div>

            <div class="col-12">
                <button class="btn btn-primary" type="submit" name="signUp">Sign Up</button>
                <input type="reset" class="btn btn-warning text-light" value="Reset">
            </div>
            <p>Already have an account? <a href="{{ route('member.login') }}" class="text-decoration-none text-primary">Sign In</a></p>
        </form>
    </div>
</div>
@endsection