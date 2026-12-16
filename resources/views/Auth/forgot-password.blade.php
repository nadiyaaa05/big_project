<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Outdoor Rental</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="card border-0 shadow rounded-4 p-4" style="width: 100%; max-width: 460px;">

            <div class="text-center mb-4">
                <h3 class="fw-bold">Lupa Password?</h3>
                <p class="text-muted">
                    Masukkan email akun Anda untuk menerima link reset password.
                </p>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control form-control-lg"
                        placeholder="Masukkan email terdaftar" value="{{ old('email') }}" required>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100">
                    Kirim Link Reset Password
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-success text-decoration-none">
                    Kembali ke Login
                </a>
            </div>

        </div>
    </div>

</body>

</html>
