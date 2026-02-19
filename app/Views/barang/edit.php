<?php
// Memanggil layout header (berisi head, CSS, dll)
?>
<?= view('layout/header'); ?>

<?php
// Memanggil navbar utama aplikasi
?>
<?= view('layout/navbar'); ?>

<!-- Container utama halaman edit barang -->
<div class="container mt-4">

    <!-- Card Bootstrap sebagai pembungkus form -->
    <div class="card shadow-sm">

        <!-- Header card -->
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Edit Barang</h5>
        </div>

        <!-- Body card -->
        <div class="card-body">

            <!-- 
                Form untuk mengedit data barang
                Action mengarah ke controller barang method update
                ID barang dikirim melalui URL
            -->
            <form action="<?= site_url('barang/update/' . $barang['id_barang']); ?>" method="post">

                <!-- Input nama barang (data lama ditampilkan kembali) -->
                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input
                        type="text"
                        name="nama_barang"
                        class="form-control"
                        value="<?= $barang['nama_barang']; ?>"
                        required>
                </div>

                <!-- Dropdown kategori barang -->
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select" required>

                        <?php
                        // Looping data kategori
                        // Kategori yang sesuai dengan data barang akan dipilih otomatis
                        ?>
                        <?php foreach ($kategori as $k): ?>
                            <option
                                value="<?= $k['id_kategori']; ?>"
                                <?= ($k['id_kategori'] == $barang['id_kategori']) ? 'selected' : ''; ?>>
                                <?= $k['nama_kategori']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Input stok barang -->
                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input
                        type="number"
                        name="stok"
                        class="form-control"
                        value="<?= $barang['stok']; ?>"
                        required>
                </div>

                <!-- Input harga barang -->
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input
                        type="number"
                        name="harga"
                        class="form-control"
                        value="<?= $barang['harga']; ?>"
                        required>
                </div>

                <!-- Tombol aksi -->
                <div class="d-flex justify-content-end gap-2">

                    <!-- Tombol kembali ke halaman daftar barang -->
                    <a href="<?= site_url('barang'); ?>" class="btn btn-secondary">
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