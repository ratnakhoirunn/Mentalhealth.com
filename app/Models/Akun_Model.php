<?php

namespace App\Models;

use CodeIgniter\Model;

class Akun_Model extends Model
{
    protected $table = 'akun_konsumen';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'kota', 'alamat', 'email', 'password'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getUserById($id)
    {
        return $this->where('id', $id)->first(); // Mengambil user dengan ID tertentu
    }

    public function login($email, $password)
    {
        // Cek apakah ada user dengan email tersebut
        $user = $this->where('email', $email)->first();

        // Jika user ditemukan, verifikasi password
        if ($user && password_verify($password, $user['password'])) {
            return $user; // Return data user jika login sukses
        }

        return null; // Return null jika email atau password salah
    }

    // Ambil user berdasarkan email
    public function getUserByEmail($email)
    {
        return $this->where('email', $email)->first();
    }

    // Ambil user berdasarkan ID
    public function getUser($id)
    {
        return $this->find($id);
    }

    // Update user
    public function updateUser($id, $data)
    {
        return $this->update($id, $data);
    }

    // Hapus user
    public function deleteUser($id)
    {
        return $this->delete($id);
    }
}
