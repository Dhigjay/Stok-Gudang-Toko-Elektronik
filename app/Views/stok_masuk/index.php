<?php
// Memanggil layout header (berisi head HTML, CSS, dll)
?>
<?= view('layout/header'); ?>

<?php
// Memanggil navbar utama aplikasi
?>
<?= view('layout/navbar'); ?>

<!-- Container utama halaman stok masuk -->
<div class="container mt-4">
    <div class="row">

        <!-- ===================== -->
        <!-- Form Input Stok Masuk -->
        <!-- ===================== -->
        <div class="col-md-4">
            <div class="card shadow-sm">

                <!-- Header form -->
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">Stok Masuk</h6>
                </div>

                <div class="card-body">

                    <!-- 
                        Form untuk mencatat transaksi stok masuk
                        Data dikirim menggunakan metode POST
                        Action diarahkan ke controller stok-masuk method store
                    -->
                    <form action="<?= site_url('stok-masuk/store'); ?>" method="post">

                        <!-- Pilihan barang -->
                        <div class="mb-3">
                            <label class="form-label">Barang</label>
                            <select name="id_barang" class="form-select" required>
                                <option value="">-- Pilih Barang --</option>

                                <?php
                                // Looping data barang
                                // Menampilkan daftar barang yang tersedia
                                ?>
                                <?php foreach ($barang as $b): ?>
                                    <option value="<?= $b['id_barang']; ?>">
                                        <?= $b['nama_barang']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Input jumlah barang yang masuk -->
                        <div class="mb-3">
                            <label class="form-label">Jumlah</label>
                            <input
                                type="number"
                                name="jumlah"
                                class="form-control"
                                required>
                        </div>

                        <!-- Input tanggal stok masuk -->
                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input
                                type="date"
                                name="tanggal"
                                class="form-control"
                                required>
                        </div>

                        <!-- Input keterangan (opsional) -->
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <input
                                type="text"
                                name="keterangan"
                                class="form-control">
                        </div>

                        <!-- Tombol simpan -->
                        <button type="submit" class="btn btn-success w-100">
                            Simpan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ====================== -->
        <!-- Tabel Riwayat Stok Masuk -->
        <!-- ====================== -->
        <div class="col-md-8">
            <div class="card shadow-sm">

                <!-- Header tabel -->
                <div class="card-header bg-dark text-white">
                    <h6 class="mb-0">Riwayat Stok Masuk</h6>
                </div>

                <div class="card-body">

                    <!-- Tabel riwayat stok masuk -->
                    <table class="table table-bordered table-striped">

                        <!-- Header tabel -->
                        <thead class="table-secondary">
                            <tr>
                                <th>No</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>

                        <!-- Body tabel -->
                        <tbody>
                            <?php
                            // Inisialisasi nomor urut
                            // Looping data riwayat stok masuk
                            ?>
                            <?php $no = 1;
                            foreach ($stok_masuk as $s): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $s['nama_barang']; ?></td>
                                    <td><?= $s['jumlah']; ?></td>
                                    <td><?= $s['tanggal']; ?></td>
                                    <td><?= $s['keterangan']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
// Memanggil layout footer
?>
<?= view('layout/footer'); ?>