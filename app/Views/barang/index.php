<?php
// Memanggil layout header (berisi head HTML, CSS, dll)
?>
<?= view('layout/header'); ?>

<?php
// Memanggil navbar utama aplikasi
?>
<?= view('layout/navbar'); ?>

<!-- Container utama halaman data barang -->
<div class="container mt-4">

    <!-- Judul halaman dan tombol tambah data -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Barang</h3>

        <!-- Tombol menuju halaman tambah barang -->
        <a href="<?= site_url('barang/create'); ?>" class="btn btn-primary">
            + Tambah Barang
        </a>
    </div>

    <!-- Card Bootstrap sebagai pembungkus tabel -->
    <div class="card shadow-sm">
        <div class="card-body">

            <!-- 
                Tabel untuk menampilkan seluruh data barang
                Data diambil dari variabel $barang yang dikirim controller
            -->
            <table class="table table-bordered table-striped align-middle">

                <!-- Header tabel -->
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Harga</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <!-- Body tabel -->
                <tbody>
                    <?php
                    // Inisialisasi nomor urut
                    // Looping data barang
                    ?>
                    <?php $no = 1;
                    foreach ($barang as $b): ?>
                        <tr>
                            <!-- Nomor urut -->
                            <td><?= $no++; ?></td>

                            <!-- Nama barang -->
                            <td><?= $b['nama_barang']; ?></td>

                            <!-- Nama kategori (jika tidak ada, tampilkan '-') -->
                            <td><?= $b['nama_kategori'] ?? '-'; ?></td>

                            <!-- Stok barang dengan indikator warna -->
                            <td>
                                <span class="badge bg-<?= ($b['stok'] <= 5) ? 'danger' : 'success'; ?>">
                                    <?= $b['stok']; ?>
                                </span>
                            </td>

                            <!-- Harga barang dengan format rupiah -->
                            <td>
                                Rp <?= number_format($b['harga'], 0, ',', '.'); ?>
                            </td>

                            <!-- Tombol aksi edit dan hapus -->
                            <td>
                                <!-- Tombol edit -->
                                <a href="<?= site_url('barang/edit/' . $b['id_barang']); ?>"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <!-- Tombol hapus dengan konfirmasi -->
                                <a href="<?= site_url('barang/delete/' . $b['id_barang']); ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Hapus data ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>

            </table>
        </div>
    </div>
</div>

<?php
// Memanggil layout footer
?>
<?= view('layout/footer'); ?>