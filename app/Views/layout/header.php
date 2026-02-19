<!DOCTYPE html>
<html lang="id">

<head>
    <!-- Menentukan karakter encoding agar mendukung huruf khusus -->
    <meta charset="UTF-8">

    <!-- Judul halaman yang tampil di tab browser -->
    <title>Stok Gudang Toko Alat Elektronik</title>

    <!-- ===================== FONT ===================== -->
    <!-- Menggunakan Google Font "Poppins" agar tampilan lebih modern -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- ===================== BOOTSTRAP ===================== -->
    <!-- Framework CSS untuk mempermudah pembuatan tampilan responsif -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ===================== STYLE TAMBAHAN ===================== -->
    <style>
        /* Style dasar body */
        body {
            background-color: #f5f6fa;
            font-family: 'Poppins', sans-serif;
        }

        /* Style untuk header utama aplikasi */
        .app-header {
            background: linear-gradient(90deg, #1e3a8a, #2563eb);
            color: white;
        }

        /* Style judul pada header */
        .app-header h1 {
            font-size: 1.6rem;
            margin: 0;
            font-weight: 600;
        }

        /* Style tagline pada header */
        .app-header p {
            margin: 0;
            font-size: 0.9rem;
            color: #e0e7ff;
        }
    </style>
</head>

<body>

    <!-- ===================== HEADER ===================== -->
    <!--
Header adalah bagian paling atas halaman.
Fungsi:
1. Menampilkan identitas aplikasi
2. Menampilkan logo, judul, dan tagline
3. Menyediakan search bar
4. Menampilkan informasi user (login / logout)
Header ini akan tampil di semua halaman.
-->
    <div class="app-header py-3">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">

            <!-- ===== Logo + Judul Website ===== -->
            <div class="d-flex align-items-center gap-3">
                <!-- Logo aplikasi -->
                <img src="<?= base_url('images/electronics (1).png'); ?>"
                    alt="Logo Elektronik"
                    style="width:50px; height:50px; object-fit:contain;">

                <!-- Judul dan tagline aplikasi -->
                <div>
                    <h1>Stok Gudang Toko Alat Elektronik</h1>
                    <p>Manajemen Stok & Gudang Modern</p>
                </div>
            </div>

            <!-- ===== Search Bar ===== -->
            <!-- Digunakan untuk mencari data barang -->
            <form class="d-flex" action="<?= site_url('barang'); ?>" method="get">
                <input class="form-control me-2"
                    type="search"
                    name="keyword"
                    placeholder="Cari barang..."
                    value="<?= esc($_GET['keyword'] ?? ''); ?>">
                <button class="btn btn-light" type="submit">Cari</button>
            </form>

            <!-- ===== Informasi User ===== -->
            <!-- Menampilkan nama user jika sudah login, atau tombol login jika belum -->
            <div>
                <?php if (session()->get('logged_in')): ?>
                    <span class="me-2">Halo, <strong><?= session('username'); ?></strong></span>
                    <a href="<?= site_url('logout'); ?>" class="btn btn-outline-light btn-sm">Logout</a>
                <?php else: ?>
                    <a href="<?= site_url('login'); ?>" class="btn btn-outline-light btn-sm">Login</a>
                <?php endif; ?>
            </div>

        </div>
    </div>