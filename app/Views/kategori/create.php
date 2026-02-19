<?php
// Memanggil layout header (berisi head HTML, CSS, dll)
?>
<?= view('layout/header'); ?>

<?php
// Memanggil navbar utama aplikasi
?>
<?= view('layout/navbar'); ?>

<!-- Container utama halaman tambah kategori -->
<div class="container mt-4">

    <!-- Card Bootstrap sebagai pembungkus form -->
    <div class="card shadow-sm">

        <!-- Header card -->
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Kategori</h5>
        </div>

        <!-- Body card -->
        <div class="card-body">

            <!-- 
                Form untuk menambahkan data kategori baru
                Data dikirim menggunakan metode POST
                Action diarahkan ke controller kategori method store
            -->
            <form action="<?= site_url('kategori/store'); ?>" method="post">

                <!-- Input nama kategori -->
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input
                        type="text"
                        name="nama_kategori"
                        class="form-control"
                        placeholder="Masukkan nama kategori"
                        required>
                </div>

                <!-- Tombol aksi -->
                <div class="d-flex justify-content-end gap-2">

                    <!-- Tombol kembali ke halaman daftar kategori -->
                    <a href="<?= site_url('kategori'); ?>" class="btn btn-secondary">
                        Kembali
                    </a>

                    <!-- Tombol submit untuk menyimpan data -->
                    <button type="submit" class="btn btn-success">
                        Simpan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

<?php
// Memanggil layout footer
?>
<?= view('layout/footer'); ?>