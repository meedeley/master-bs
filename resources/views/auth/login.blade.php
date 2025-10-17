<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - Sistem Informasi</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-primary">
<div class="container-fluid vh-100">
    <div class="row justify-content-center align-items-center h-100">
        <div class="col-lg-8 col-md-10 col-sm-11">
            <div class="card shadow-lg border-0">
                <div class="row g-0">
                    <!-- Sisi Kiri - Gambar/Banner -->
                    <div class="col-md-6 bg-primary d-flex align-items-center justify-content-center text-white">
                        <div class="text-center p-4">
                            <img src="{{ asset('logo.png') }}" width="200px" height="200px">
                            <h2 class="mb-3">Sistem Penilaian</h2>
                            <p class="lead">Selamat datang di aplikasi manajemen data terintegrasi</p>
                        </div>
                    </div>

                    <!-- Sisi Kanan - Form Login -->
                    <div class="col-md-6">
                        <div class="card-body p-5">
                            <div class="text-center mb-4">
                                <h3 class="fw-bold">Masuk ke Akun</h3>
                                <p class="text-muted">Silakan masukkan data login Anda</p>
                            </div>

                            <form action="{{ route('login') }}" method="POST">
                                @csrf

                                <!-- Username -->
                                <div class="mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-user text-muted"></i>
                                            </span>
                                        <input type="text"
                                               class="form-control"
                                               id="username"
                                               name="username"
                                               placeholder="Masukkan username"
                                               autocomplete="off"
                                               required>
                                    </div>
                                </div>

                                <!-- Password -->
                                <div class="mb-4">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-lock text-muted"></i>
                                            </span>
                                        <input type="password"
                                               class="form-control"
                                               id="password"
                                               name="password"
                                               placeholder="Masukkan password"
                                               autocomplete="off"
                                               required>
                                    </div>
                                </div>

                                <!-- Login Button -->
                                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold">
                                    <i class="fas fa-sign-in-alt me-2"></i>Masuk
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
</body>

</html>
