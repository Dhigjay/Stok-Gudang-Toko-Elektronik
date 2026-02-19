<?php
// Memanggil layout header (berisi <head>, CSS, dll)
?>
<?= view('layout/header'); ?>

<?php
// Memanggil navbar utama aplikasi
?>
<?= view('layout/navbar'); ?>

<!-- Container utama untuk menampilkan form tambah barang -->
<div class="container mt-4">

    <!-- Card Bootstrap sebagai pembungkus form -->
    <div class="card shadow-sm">

        <!-- Header card -->
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Barang</h5>
        </div>

        <!-- Body card -->
        <div class="card-body">

            <!-- 
                Form untuk menambahkan data barang baru
                Data dikirim menggunakan metode POST
                Action diarahkan ke controller barang method store
            -->
            <form action="<?= site_url('barang/store'); ?>" method="post">

                <!-- Input nama barang -->
                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input
                        type="text"
                        name="nama_barang"
                        class="form-control"
                        placeholder="Masukkan nama barang"
                        required>
                </div>

                <!-- Dropdown kategori barang -->
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>

                        <?php
                        // Looping data kategori yang dikirim dari controller
                        ?>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id_kategori']; ?>">
                                <?= $k['nama_kategori']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Input stok awal barang -->
                <div class="mb-3">
                    <label class="form-label">Stok Awal</label>
                    <input
                        type="number"
                        name="stok"
                        class="form-control"
                        placeholder="0"
                        required>
                </div>

                <!-- Input harga barang -->
                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input
                        type="number"
                        name="harga"
                        class="form-control"
                        placeholder="Masukkan harga"
                        required>
                </div>

                <!-- Tombol aksi -->
                <div class="d-flex justify-content-end gap-2">

                    <!-- Tombol kembali ke halaman daftar barang -->
                    <a href="<?= site_url('barang'); ?>" class="btn btn-secondary">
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
// Memanggil layout footer (penutup halaman)
?>
<?= view('layout/footer'); ?>