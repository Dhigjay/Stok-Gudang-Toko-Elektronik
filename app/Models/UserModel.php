<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Menentukan tabel users
    protected $table = 'users';

    // Primary key tabel users
    protected $primaryKey = 'id_user';

    // Tipe data yang dikembalikan
    protected $returnType = 'array';

    // Menggunakan auto increment pada primary key
    protected $useAutoIncrement = true;

    // Field yang boleh diisi melalui form
    protected $allowedFields = [
        'username',
        'password',
        'role'
    ];

    // Tidak menggunakan timestamp otomatis
    protected $useTimestamps = false;
}
