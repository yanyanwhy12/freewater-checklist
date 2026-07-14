<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Free Water System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f4f7f6;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border: none;
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="container px-3">
    <div class="card login-card shadow-sm mx-auto bg-white p-4">
        <div class="text-center mb-4">
            <!-- Panggil logo Pertamina -->
            <img src="{{ asset('images/LOGO.PNG') }}" width="140" alt="Logo" class="mb-3">
            <h5 class="fw-bold text-dark mb-1">Panel Kontrol Admin</h5>
            <small class="text-muted">Masukkan akun untuk akses & Hapus</small>
        </div>

        @if(session('error'))
            <div class="alert alert-danger py-2 shadow-sm" style="font-size: 0.85rem;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <!-- Username -->
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
                </div>
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="form-label small fw-bold text-secondary">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm bg-gradient mb-2">
                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Aplikasi
            </button>
            
            <a href="{{ route('history') }}" class="btn btn-outline-secondary w-100 btn-sm py-2">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat AMT
            </a>
        </form>
    </div>
</div>

</body>
</html>