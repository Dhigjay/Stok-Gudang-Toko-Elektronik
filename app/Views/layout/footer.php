<!-- ===================== FOOTER ===================== -->
<!--
Footer merupakan bagian paling bawah dari halaman web.

Fungsi Footer:
1. Menampilkan informasi hak cipta (copyright)
2. Menyediakan informasi kontak
3. Menyediakan link penting (tentang aplikasi, bantuan, dll)
4. Menjadi penutup visual halaman agar tampilan terlihat rapi dan lengkap

Footer akan selalu muncul di semua halaman website.
-->

<footer class="bg-dark text-light mt-5 pt-4 pb-3">
    <div class="container">
        <div class="row">

            <!-- Informasi Aplikasi -->
            <div class="col-md-4 mb-3">
                <h6 class="fw-bold">Inventaris Toko Elektronik</h6>
                <p class="small text-muted">
                    Sistem manajemen inventaris untuk mengelola data barang,
                    kategori, serta pergerakan stok masuk dan keluar secara modern.
                </p>
            </div>

            <!-- Kontak -->
            <div class="col-md-4 mb-3">
                <h6 class="fw-bold">Kontak</h6>
                <ul class="list-unstyled small">
                    <li>Email : tokoelektronik@gmail.com</li>
                    <li>Telepon : 08xxxxxxxxxx</li>
                    <li>Alamat : Surakarta, Central Java</li>
                </ul>
            </div>

            <!-- Link Penting -->
            <div class="col-md-4 mb-3">
                <h6 class="fw-bold">Menu Cepat</h6>
                <ul class="list-unstyled small">
                    <li><a href="<?= site_url('/'); ?>" class="text-decoration-none text-light">Home</a></li>
                    <li><a href="<?= site_url('barang'); ?>" class="text-decoration-none text-light">Barang</a></li>
                    <li><a href="<?= site_url('kategori'); ?>" class="text-decoration-none text-light">Kategori</a></li>
                    <li><a href="<?= site_url('stok-masuk'); ?>" class="text-decoration-none text-light">Stok Masuk</a></li>
                    <li><a href="<?= site_url('stok-keluar'); ?>" class="text-decoration-none text-light">Stok Keluar</a></li>
                </ul>
            </div>

        </div>

        <hr class="border-secondary">

        <!-- Copyright -->
        <div class="text-center small text-muted">
            &copy; <?= date('Y'); ?> Inventaris Toko Elektronik — All Rights Reserved.
        </div>
    </div>
</footer>

<!-- ===================== BOOTSTRAP JS ===================== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
