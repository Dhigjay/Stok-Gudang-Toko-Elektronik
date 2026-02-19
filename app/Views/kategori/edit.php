<?php
// Memanggil layout header (berisi head HTML, CSS, dll)
?>
<?= view('layout/header'); ?>

<?php
// Memanggil navbar utama aplikasi
?>
<?= view('layout/navbar'); ?>

<!-- Container utama halaman edit kategori -->
<div class="container mt-4">

    <!-- Card Bootstrap sebagai pembungkus form -->
    <div class="card shadow-sm">

        <!-- Header card -->
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Edit Kategori</h5>
        </div>

        <!-- Body card -->
        <div class="card-body">

            <!-- 
                Form untuk mengedit data kategori
                Action diarahkan ke controller kategori method update
                ID kategori dikirim melalui URL
            -->
            <form action="<?= site_url('kategori/update/' . $kategori['id_kategori']); ?>" method="post">

                <!-- Input nama kategori (data lama ditampilkan kembali) -->
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input
                        type="text"
                        name="nama_kategori"
                        class="form-control"
                        value="<?= $kategori['nama_kategori']; ?>"
                        required>
                </div>

                <!-- Tombol aksi -->
                <div class="d-flex justify-content-end gap-2">

                    <!-- Tombol kembali ke halaman daftar kategori -->
                    <a href="<?= site_url('kategori'); ?>" class="btn btn-secondary">
                        Kembali
                    </a>

                    <!-- Tombol submit untuk memperbarui data -->
                    <button type="submit" class="btn btn-success">
                        Update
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