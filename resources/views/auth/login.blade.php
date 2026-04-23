<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SI Hutang</title>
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
                        <h4 class="fw-bold text-center mb-4 text-primary">Selamat Datang</h4>
                        
                        @if ($errors->any())
                            <div class="alert alert-danger border-0 shadow-sm rounded-3 small">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label small fw-bold text-muted">EMAIL</label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 bg-light rounded-start-3 ps-3"><i class="bi bi-envelope text-muted"></i></span>
                                    <input type="email" class="form-control border-start-0" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                                </div>
                            </div>
<div class="mb-4">
    <label for="password" class="form-label small fw-bold text-muted">PASSWORD</label>
    <div class="input-group">
        <span class="input-group-text border-0 bg-light rounded-start-3 ps-3">
            <i class="bi bi-key text-muted"></i>
        </span>
        <input type="password" class="form-control border-start-0 border-end-0" 
               id="password" name="password" placeholder="******" required>
        <button class="input-group-text border-0 bg-light rounded-end-3" 
                type="button" onclick="togglePassword()">
            <i class="bi bi-eye" id="toggleIcon"></i>
        </button>
    </div>
</div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary shadow-sm">Masuk Sekarang</button>
                            </div>
                        </form>
                    </div>
                    <div class="text-center mt-3">
                        <small class="text-muted">Belum punya akun? <a href="{{ route('register') }}" class="text-primary fw-bold text-decoration-none">Daftar disini</a></small>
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
function togglePassword() {
    const password = document.getElementById("password");
    const icon = document.getElementById("toggleIcon");

    if (password.type === "password") {
        password.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        password.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}
</script>

</body>
</html>
