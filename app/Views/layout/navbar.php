<!-- ===================== NAVBAR ===================== -->
<!--
Navbar adalah menu navigasi utama aplikasi.
Fungsi Navbar:
1. Menyediakan menu untuk berpindah halaman
2. Memudahkan user mengakses fitur utama sistem
3. Menjadi penunjuk struktur aplikasi

Menu yang tersedia:
- Home
- Barang
- Kategori
- Stok Masuk
- Stok Keluar

Navbar ditempatkan di tengah dan dibuat responsif dengan Bootstrap.
-->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">

        <!-- Tombol hamburger (muncul di layar kecil / mobile) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu navbar -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarMenu">
            <ul class="navbar-nav gap-3">

                <!-- Menu Home -->
                <li class="nav-item">
                    <a class="nav-link nav-custom" href="<?= site_url('/') ?>">Home</a>
                </li>

                <!-- Menu Barang -->
                <li class="nav-item">
                    <a class="nav-link nav-custom" href="<?= site_url('barang') ?>">Barang</a>
                </li>

                <!-- Menu Kategori -->
                <li class="nav-item">
                    <a class="nav-link nav-custom" href="<?= site_url('kategori') ?>">Kategori</a>
                </li>

                <!-- Menu Stok Masuk -->
                <li class="nav-item">
                    <a class="nav-link nav-custom" href="<?= site_url('stok-masuk') ?>">Stok Masuk</a>
                </li>

                <!-- Menu Stok Keluar -->
                <li class="nav-item">
                    <a class="nav-link nav-custom" href="<?= site_url('stok-keluar') ?>">Stok Keluar</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- ===================== STYLE NAVBAR ===================== -->
<!--
Style berikut digunakan untuk:
1. Memberikan efek hover pada menu
2. Membuat garis bawah animasi saat menu disentuh
3. Memberi kesan modern dan interaktif
-->
<style>
    .nav-custom {
        position: relative;
        font-weight: 500;
        color: #1f2933 !important;
        padding: 6px 12px;
        transition: all 0.3s ease;
    }

    /* Warna teks berubah saat hover */
    .nav-custom:hover {
        color: #2563eb !important;
    }

    /* Garis bawah animasi */
    .nav-custom::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 0%;
        height: 2px;
        background-color: #2563eb;
        transition: width 0.3s ease;
    }

    /* Efek garis muncul saat hover */
    .nav-custom:hover::after {
        width: 100%;
    }
</style>