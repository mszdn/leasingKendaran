<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        /* Responsive helper */
        @media (max-width: 576px) {
            .login-card {
                box-shadow: none;
                border: none;
            }
        }
    </style>
</head>

<body class="bg-light">

    <div class="container min-vh-100 d-flex justify-content-center align-items-center px-3">
        <div class="card shadow-sm w-100 login-card" style="max-width: 400px;">

            <!-- Logo -->
            <div class="d-flex justify-content-center align-items-center bg-primary text-white rounded-circle mx-auto mt-4"
                style="width: 60px; height: 60px;">
                <i class="bi bi-building fs-3"></i>
            </div>

            <!-- Title -->
            <div class="text-center text-dark mt-3 px-3">
                <p class="mb-0 fw-bold">Sistem Manajemen Leasing</p>
                <p class="mb-0">Masuk ke akun Anda untuk melanjutkan</p>
            </div>

            <!-- Form -->
            <div class="card-body pt-3">
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="nama@contoh.com"
                            required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Masukkan kata sandi Anda" required>
                            <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
                                <i class="bi bi-eye-slash"></i>
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">
                        Masuk
                    </button>
                </form>
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function () {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);

            const icon = this.querySelector('i');
            icon.classList.toggle('bi-eye');
            icon.classList.toggle('bi-eye-slash');
        });
    </script>

</body>

</html>