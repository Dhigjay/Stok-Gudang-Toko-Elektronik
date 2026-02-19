<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    // Menentukan tabel yang digunakan oleh model ini
    protected $table = 'kategori';

    // Menentukan primary key pada tabel kategori
    protected $primaryKey = 'id_kategori';

    // Field yang boleh diisi melalui form (keamanan)
    protected $allowedFields = ['nama_kategori'];
}
