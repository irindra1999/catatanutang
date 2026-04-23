<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - SI Hutang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #4361ee;
            background-color: white;
        }
        .btn-primary {
            background-color: #4361ee;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #3f37c9;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">

            <div class="text-center text-white mb-4">
                <i class="bi bi-person-vcard fs-1"></i>
                <h3 class="fw-bold mt-2">SI Hutang</h3>
                <p class="text-white-50">Sistem Informasi Pencatatan Hutang</p>
            </div>

            <div class="card p-4">
                <div class="card-body">
                    <h4 class="fw-bold text-center mb-4 text-primary">Daftar Akun</h4>

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm rounded-3 small">
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register') }}" method="POST">
                        @csrf

                        <!-- Nama -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">NAMA LENGKAP</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light rounded-start-3 ps-3">
                                    <i class="bi bi-person text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0"
                                       name="name" placeholder="John Doe" required>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">EMAIL</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light rounded-start-3 ps-3">
                                    <i class="bi bi-envelope text-muted"></i>
                                </span>
                                <input type="email" class="form-control border-start-0"
                                       name="email" placeholder="nama@email.com" required>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted">PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light rounded-start-3 ps-3">
                                    <i class="bi bi-key text-muted"></i>
                                </span>
                                <input type="password"
                                       class="form-control border-start-0 border-end-0"
                                       id="password"
                                       name="password"
                                       placeholder="******"
                                       required>
                                <button type="button"
                                        class="input-group-text border-0 bg-light rounded-end-3"
                                        onclick="togglePassword('password','iconPassword')">
                                    <i class="bi bi-eye" id="iconPassword"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-muted">KONFIRMASI PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light rounded-start-3 ps-3">
                                    <i class="bi bi-check-circle text-muted"></i>
                                </span>
                                <input type="password"
                                       class="form-control border-start-0 border-end-0"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       placeholder="******"
                                       required>
                                <button type="button"
                                        class="input-group-text border-0 bg-light rounded-end-3"
                                        onclick="togglePassword('password_confirmation','iconPasswordConfirm')">
                                    <i class="bi bi-eye" id="iconPasswordConfirm"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary shadow-sm">
                                Daftar Sekarang
                            </button>
                        </div>
                    </form>
                </div>

                <div class="text-center mt-3">
                    <small class="text-muted">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none">
                            Masuk disini
                        </a>
                    </small>
                </div>
            </div>

            <div class="text-center mt-4 text-white-50 small">
                &copy; {{ date('Y') }} Buatan Indra
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    if (input.type === "password") {
        input.type = "text";
        icon.classList.replace("bi-eye", "bi-eye-slash");
    } else {
        input.type = "password";
        icon.classList.replace("bi-eye-slash", "bi-eye");
    }
}
</script>

</body>
</html>
