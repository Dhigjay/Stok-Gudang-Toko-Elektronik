<?php

namespace App\Models;

use CodeIgniter\Model;

class StokMasukModel extends Model
{
    // Menentukan tabel stok masuk
    protected $table = 'stok_masuk';

    // Primary key tabel stok_masuk
    protected $primaryKey = 'id_masuk';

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
