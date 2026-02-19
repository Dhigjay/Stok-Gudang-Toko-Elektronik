<?php
// Memanggil layout header (berisi head HTML, CSS, dll)
?>
<?= view('layout/header'); ?>

<?php
// Memanggil navbar utama aplikasi
?>
<?= view('layout/navbar'); ?>

<!-- Container utama halaman data kategori -->
<div class="container mt-4">

    <!-- Judul halaman dan tombol tambah kategori -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Data Kategori</h3>

        <!-- Tombol menuju halaman tambah kategori -->
        <a href="<?= site_url('kategori/create'); ?>" class="btn btn-primary">
            + Tambah Kategori
        </a>
    </div>

    <!-- Card Bootstrap sebagai pembungkus tabel -->
    <div class="card shadow-sm">
        <div class="card-body">

            <!-- 
                Tabel untuk menampilkan seluruh data kategori
                Data diambil dari variabel $kategori yang dikirim controller
            -->
            <table class="table table-bordered table-striped align-middle">

                <!-- Header tabel -->
                <thead class="table-dark">
                    <tr>
                        <th width="80">No</th>
                        <th>Nama Kategori</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <!-- Body tabel -->
                <tbody>
                    <?php
                    // Inisialisasi nomor urut
                    // Looping data kategori
                    ?>
                    <?php $no = 1;
                    foreach ($kategori as $k): ?>
                        <tr>
                            <!-- Nomor urut -->
                            <td><?= $no++; ?></td>

                            <!-- Nama kategori -->
                            <td><?= $k['nama_kategori']; ?></td>

                            <!-- Tombol aksi edit dan hapus -->
                            <td>
                                <!-- Tombol edit -->
                                <a href="<?= site_url('kategori/edit/' . $k['id_kategori']); ?>"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <!-- Tombol hapus dengan konfirmasi -->
                                <a href="<?= site_url('kategori/delete/' . $k['id_kategori']); ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Hapus kategori ini?')">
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