<?php

namespace App\Models;

use CodeIgniter\Model;

class PemesananModel extends Model
{
    protected $table = 'pemesanan';
    protected $primaryKey = 'id';
    
    // Pastikan user_id sudah ditambahkan di sini
    protected $allowedFields = ['user_id', 'paket_id', 'nama', 'no_hp', 'alamat', 'pesan'];
    
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}