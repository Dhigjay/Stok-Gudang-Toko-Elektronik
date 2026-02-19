<?php

namespace App\Models;

use CodeIgniter\Model;

class SupplierModel extends Model
{
    // Menentukan tabel supplier
    protected $table = 'supplier';

    // Primary key tabel supplier
    protected $primaryKey = 'id_supplier';

    // Field yang boleh diisi melalui form
    protected $allowedFields = [
        'nama_supplier',
        'kontak'
    ];
}
