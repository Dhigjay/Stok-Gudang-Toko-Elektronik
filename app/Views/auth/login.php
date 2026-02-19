<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Inventaris Toko Elektronik</title>

    <!-- Menghubungkan font Poppins dari Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Menghubungkan Bootstrap untuk styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Styling tambahan untuk background dan font -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
        }
    </style>
</head>
<body>

<!-- Container utama agar form berada di tengah layar -->
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    
    <!-- Card sebagai wadah form login -->
    <div class="card shadow-lg border-0" style="width: 380px;">
        <div class="card-body p-4">

            <!-- Judul halaman login -->
            <div class="text-center mb-4">
                <h4 class="fw-bold">Login Admin</h4>
                <p class="text-muted small">Silakan masuk untuk mengelola sistem</p>
            </div>

            <!-- Menampilkan pesan error jika login gagal -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger text-center small">
                    <?= session()->getFlashdata('error'); ?>
                </div>
            <?php endif; ?>

            <!-- Form login yang mengirim data ke route 'login' -->
            <form action="<?= site_url('login'); ?>" method="post">

                <!-- Input username -->
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <!-- Input password -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <!-- Tombol submit untuk proses login -->
                <button type="submit" class="btn btn-primary w-100 mt-2">
                    Login
                </button>
            </form>

        </div>
    </div>
</div>

<!-- Script Bootstrap untuk komponen interaktif -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
