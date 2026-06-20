<!-- resources/views/auth/member/login.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign In || Member</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/de8de52639.js" crossorigin="anonymous"></script>
    <style>
        body {
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
            position: relative;
        }
        .logo-wrapper {
            position: absolute;
            top: -45px;
            left: 50%;
            transform: translateX(-50%);
            background: white;
            padding: 10px;
            border-radius: 50%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .logo-wrapper img {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            object-fit: cover;
        }
        .card-header-custom {
            padding-top: 50px;
            text-align: center;
        }
        .card-header-custom h1 {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        .card-header-custom hr {
            width: 80px;
            margin: 10px auto;
            border: 2px solid #3498db;
            opacity: 0.5;
        }
        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        .btn-primary {
            background: #3498db;
            border: none;
            padding: 10px 35px;
            font-weight: 600;
            border-radius: 25px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }
        .btn-success {
            background: #2ecc71;
            border: none;
            padding: 10px 35px;
            font-weight: 600;
            border-radius: 25px;
            transition: all 0.3s;
        }
        .btn-success:hover {
            background: #27ae60;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.4);
        }
        .input-group-text {
            background: #f8f9fa;
            border-right: none;
            color: #7f8c8d;
        }
        .input-group .form-control {
            border-left: none;
        }
        .input-group .form-control:focus {
            border-left: none;
        }
        .alert {
            border-radius: 10px;
        }
        .signup-link {
            color: #3498db;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }
        .signup-link:hover {
            color: #2980b9;
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card p-4">
                <!-- Logo -->
                <div class="logo-wrapper">
                    <img src="{{ asset('assets/memberLogo.png') }}" alt="Member Logo">
                </div>

                <!-- Header -->
                <div class="card-header-custom">
                    <h1>Sign In</h1>
                    <hr>
                    <p class="text-muted mb-4">Silahkan login untuk melanjutkan</p>
                </div>

                <!-- Alert Error -->
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Form Login -->
                <form action="{{ route('member.login') }}" method="post">
                    @csrf
                    
                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">
                            <i class="fa-solid fa-user me-2"></i>Nama Lengkap
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                            <input type="text" class="form-control" name="nama" id="nama" 
                                   placeholder="Masukkan nama lengkap" required>
                        </div>
                    </div>

                    <!-- NISN -->
                    <div class="mb-3">
                        <label for="nisn" class="form-label fw-semibold">
                            <i class="fa-solid fa-hashtag me-2"></i>NISN
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-hashtag"></i></span>
                            <input type="number" class="form-control" name="nisn" id="nisn" 
                                   placeholder="Masukkan NISN" required>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">
                            <i class="fa-solid fa-lock me-2"></i>Password
                        </label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" class="form-control" name="password" id="password" 
                                   placeholder="Masukkan password" required>
                        </div>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-3 justify-content-center">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In
                        </button>
                        <a href="{{ url('/') }}" class="btn btn-success">
                            <i class="fa-solid fa-times me-2"></i>Batal
                        </a>
                    </div>

                    <!-- Sign Up Link -->
                    <p class="text-center mt-4 mb-0">
                        Don't have an account yet? 
                        <a href="{{ route('member.register') }}" class="signup-link">Sign Up</a>
                    </p>
                </form>
            </div>
            
            <!-- Footer -->
            <p class="text-center text-muted mt-3 small">
                Created by <span class="text-primary fw-bold">Mangandaralam Sakti</span> © 2023
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>