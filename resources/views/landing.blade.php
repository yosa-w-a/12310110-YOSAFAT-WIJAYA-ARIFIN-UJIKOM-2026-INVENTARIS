<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Inventaris • Inventaris</title>
    <!-- Bootstrap 5 + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background-color: #f5f7fb;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar clean */
        .navbar {
            background-color: #1e293b !important;
            padding: 0.9rem 0;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.5rem;
            color: white !important;
            letter-spacing: -0.3px;
        }

        /* Hero section */
        .hero-section {
            padding: 3.5rem 0;
        }

        .hero-icon {
            font-size: 3.2rem;
            color: #64748b;
            margin-bottom: 1.2rem;
        }

        h1.display-4 {
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.02em;
            font-size: 3rem;
        }

        .lead {
            color: #475569;
            font-weight: 400;
            font-size: 1.15rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Button utama - modern simple */
        .btn-primary-custom {
            background-color: #2563eb;
            border: none;
            color: white;
            font-weight: 500;
            padding: 0.75rem 2.2rem;
            border-radius: 40px;
            box-shadow: 0 2px 6px rgba(37, 99, 235, 0.15);
            transition: background-color 0.15s ease;
            font-size: 1.05rem;
        }

        .btn-primary-custom:hover {
            background-color: #1d4ed8;
            color: white;
        }

        .btn-primary-custom i {
            margin-right: 8px;
            font-size: 1.1rem;
        }

        /* Modal styling - simple & clean */
        .modal-content {
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 35px -8px rgba(0, 0, 0, 0.12);
        }

        .modal-header {
            border-bottom: 1px solid #eef2f6;
            padding: 1.5rem 2rem 0.75rem;
        }

        .modal-title {
            font-weight: 650;
            color: #0f172a;
            font-size: 1.6rem;
            letter-spacing: -0.3px;
        }

        .modal-body {
            padding: 1.2rem 2rem 0.5rem;
        }

        .modal-footer {
            border-top: 1px solid #eef2f6;
            padding: 1.5rem 2rem 2rem;
        }

        .form-label {
            font-weight: 550;
            color: #334155;
            margin-bottom: 0.3rem;
            font-size: 0.95rem;
        }

        .form-control {
            border-radius: 16px;
            padding: 0.7rem 1.2rem;
            border: 1.5px solid #e2e8f0;
            background-color: #ffffff;
            font-size: 0.95rem;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        /* Tombol modal */
        .btn-outline-secondary {
            border-radius: 40px;
            padding: 0.55rem 1.8rem;
            font-weight: 500;
            border: 1.5px solid #cbd5e1;
            color: #475569;
            background-color: white;
        }

        .btn-outline-secondary:hover {
            background-color: #f8fafc;
            border-color: #94a3b8;
            color: #1e293b;
        }

        .btn-primary {
            border-radius: 40px;
            padding: 0.55rem 2rem;
            font-weight: 500;
            background-color: #2563eb;
            border: none;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }

        .btn-close {
            opacity: 0.5;
        }

        .btn-close:hover {
            opacity: 0.8;
        }

        /* Alert */
        .alert {
            border-radius: 18px;
            border: none;
            font-weight: 500;
            background-color: #fee2e2;
            color: #b91c1c;
            padding: 0.9rem 1.2rem;
            font-size: 0.9rem;
        }

        /* Footer kecil */
        .footer-note {
            margin-top: auto;
            color: #64748b;
            font-size: 0.85rem;
            padding: 2.5rem 0 1.5rem;
        }

        /* Responsive */
        @media (max-width: 576px) {
            h1.display-4 { font-size: 2.5rem; }
            .hero-icon { font-size: 2.8rem; }
            .modal-content { margin: 0 10px; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-box-seam me-2" style="font-size: 1.4rem;"></i>Inventaris
            </a>
        </div>
    </nav>

    <!-- Hero Content -->
    <div class="container text-center hero-section">
        <div class="hero-icon">
            <i class="bi bi-archive"></i>
        </div>
        <h1 class="display-4">Selamat Datang di Sistem Inventaris</h1>
        <p class="lead mt-3">Kelola barang dan peminjaman dengan lebih mudah dan efisien.</p>
        <button type="button" class="btn btn-primary-custom btn-lg mt-4" data-bs-toggle="modal" data-bs-target="#loginModal">
            <i class="bi bi-box-arrow-in-right"></i> Login ke Sistem
        </button>
    </div>

    <!-- Modal Login -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">
                        <i class="bi bi-shield-lock me-2" style="color: #2563eb;"></i>Login Sistem
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        @if($errors->any())
                            <div class="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                {{ $errors->first('email') }}
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="nama@perusahaan.com" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="••••••••" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-1"></i>Tutup
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer kecil -->
    <div class="container text-center footer-note">
        <span>© 2026 Inventaris • Sistem Manajemen Aset</span>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @if ($errors->any())
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var myModal = new bootstrap.Modal(document.getElementById('loginModal'));
                myModal.show();
            });
        </script>
    @endif

</body>
</html>