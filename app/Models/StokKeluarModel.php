<?php

namespace App\Models;

use CodeIgniter\Model;

class StokKeluarModel extends Model
{
    // Menentukan tabel stok keluar
    protected $table = 'stok_keluar';

    // Primary key tabel stok_keluar
    protected $primaryKey = 'id_keluar';

    // Tipe data yang dikembalikan (array)
    protected $returnType = 'array';

    // Field yang boleh diisi dari form
    protected $allowedFields = [
        'id_barang',
        'jumlah',
        'tanggal',
        'keterangan'
    ];
}
