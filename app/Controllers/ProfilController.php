<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\Akun_Model;

class ProfilController extends Controller
{
    public function __construct()
    {
        // Memanggil model Akun_Model
        $this->AkunModel = new Akun_Model();
    }

    // Menampilkan halaman profil
    public function index()
    {
        $user_id = session()->get('user_id');
        $user = $this->AkunModel->getUserById($user_id); // Ambil data profil berdasarkan ID user
        
        return view('profil', ['user' => $user]);  // Kirim data profil ke view
    }

    // Proses edit profil
    public function edit()
    {
        $id = session()->get('user_id');
        $model = new Akun_Model();
        $user = $model->getUserById($id);

        return view('edit_profil', ['user' => $user]);
    }

    public function update()
    {
        $data = $this->request->getPost();
        $currentPassword = $data['current_password'];
        $newPassword = $data['new_password'];

        // Ambil data pengguna berdasarkan session
        $userId = session()->get('user_id');
        $user = $this->AkunModel->getUserById($userId);

        // Verifikasi password lama
        if (!password_verify($currentPassword, $user['password'])) {
            return redirect()->back()->with('error', 'Password lama salah!');
        }

        // Siapkan data yang akan diupdate
        $updateData = [
            'nama' => $data['nama'],
            'kota' => $data['kota'],
            'alamat' => $data['alamat'],
        ];

        // Jika password baru diisi, lakukan hash
        if (!empty($newPassword)) {
            $updateData['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        // Update data pengguna
        $this->AkunModel->update($userId, $updateData);

        return redirect()->to(base_url('/profil'))->with('success', 'Profil berhasil diperbarui!');
    }

    // Halaman logout
    public function logout()
    {
        // Hapus session
        session()->destroy();
        return redirect()->to(base_url('/'));
    }
    
    // Proses hapus akun
    public function delete_akun()
    {
        $user_id = session()->get('user_id');
        
        // Hapus data akun
        $this->AkunModel->deleteUser($user_id);
        session()->destroy();  // Hapus session setelah akun dihapus
        return redirect()->to(base_url('/login'))->with('success', 'Akun berhasil dihapus!');
    }
}
