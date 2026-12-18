
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Absensi Fingerprint</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #f1f5fb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 38px;
            border-radius: 18px;
            box-shadow: 0 8px 35px rgba(0,0,0,.08);
        }
        .login-icon {
            width: 65px;
            height: 65px;
            background: #e8efff;
            color: #3157a4;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 20px;
        }
        .btn-login {
            background: #3157a4;
            color: white;
            padding: 12px;
            border-radius: 9px;
            font-weight: 600;
        }
        .btn-login:hover {
            background: #244582;
            color: white;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center">
        <div class="login-icon">🔐</div>
        <h4 class="fw-bold mb-2">Selamat Datang</h4>
        <p class="text-secondary mb-4">
            Sistem Absensi Perkuliahan Fingerprint
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email"
                class="form-control form-control-lg"
                placeholder="Masukkan email"
                value="{{ old('email') }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Password</label>
            <input type="password" name="password"
                class="form-control form-control-lg"
                placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn btn-login w-100">
            Masuk
        </button>
    </form>

    <p class="text-center text-secondary small mt-4 mb-0">
        © {{ date('Y') }} Sistem Absensi Fingerprint
    </p>
</div>

</body>
</html>
