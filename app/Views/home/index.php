<?= view('layout/header'); ?>
<?= view('layout/navbar'); ?>

<!-- ================= HERO SECTION ================= -->
<!--
Hero Section berfungsi sebagai bagian pembuka halaman.
Berisi:
- Judul utama (headline)
- Subjudul / deskripsi singkat
- Gambar ilustrasi
- Call To Action (CTA)
Tujuan: menarik perhatian user saat pertama membuka website.
-->
<section class="bg-light py-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- Bagian teks -->
            <div class="col-md-6">
                <h1 class="fw-bold mb-3">
                    Stok Gudang Toko Alat Elektronik
                </h1>
                <p class="fs-5 text-muted">
                    Kelola data barang, kategori, serta pergerakan stok masuk dan keluar
                    dengan cara yang modern, cepat, dan terorganisir.
                </p>

                <!-- Tombol aksi (CTA) -->
                <div class="mt-4">
                    <a href="<?= site_url('barang'); ?>" class="btn btn-primary btn-lg me-2">
                        Kelola Barang
                    </a>
                    <a href="<?= site_url('stok-masuk'); ?>" class="btn btn-outline-secondary btn-lg">
                        Stok Masuk
                    </a>
                </div>
            </div>

            <!-- Bagian gambar -->
            <div class="col-md-6 text-center">
                <img src="<?= base_url('images/electronics (1).png'); ?>"
                    alt="Inventaris"
                    class="img-fluid"
                    style="max-height: 380px;">

            </div>
        </div>
    </div>
</section>

<!-- ================= MAIN CONTENT ================= -->
<!--
Bagian ini berfungsi sebagai konten utama halaman Home.
Menampilkan fitur-fitur utama sistem dalam bentuk card:
- Data Barang
- Stok Masuk
- Stok Keluar
-->
<section class="py-5">
    <div class="container">
        <div class="row text-center">

            <!-- Card Data Barang -->
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Data Barang</h5>
                        <p class="card-text">
                            Kelola seluruh data barang elektronik secara terstruktur.
                        </p>
                        <a href="<?= site_url('barang'); ?>" class="btn btn-sm btn-primary">
                            Lihat Barang
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card Stok Masuk -->
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Stok Masuk</h5>
                        <p class="card-text">
                            Catat barang yang masuk dari supplier atau gudang.
                        </p>
                        <a href="<?= site_url('stok-masuk'); ?>" class="btn btn-sm btn-success">
                            Input Stok Masuk
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card Stok Keluar -->
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">Stok Keluar</h5>
                        <p class="card-text">
                            Catat barang yang keluar karena penjualan atau pemakaian.
                        </p>
                        <a href="<?= site_url('stok-keluar'); ?>" class="btn btn-sm btn-danger">
                            Input Stok Keluar
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= CTA SECTION ================= -->
<!--
Call To Action Section:
Digunakan untuk mengarahkan user melakukan aksi penting,
dalam hal ini menambahkan barang baru ke sistem.
-->
<section class="bg-primary text-white py-4">
    <div class="container text-center">
        <h4 class="mb-2">Mulai kelola inventaris toko Anda sekarang</h4>
        <a href="<?= site_url('barang/create'); ?>" class="btn btn-light">
            Tambah Barang Baru?
        </a>
    </div>
</section>

<?= view('layout/footer'); ?>