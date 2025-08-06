<?php

namespace App\Models;

use CodeIgniter\Model;

class PendaftaranModel extends Model
{
    // Nama tabel di database
    protected $table = 'pendaftaran_pelatihan'; 
    // Primary key dari tabel
    protected $primaryKey = 'id';
    // Field yang bisa diisi (diperbolehkan untuk disisipkan)
    protected $allowedFields = ['nama', 'alamat', 'no_hp', 'keluhan', 'skrining_foto'];
    
    // Opsi tambahan untuk CI4
    protected $useTimestamps = true; // Jika tabel Anda memiliki field created_at dan updated_at
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}