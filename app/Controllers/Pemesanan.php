<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\PemesananModel;

class Pemesanan extends Controller
{
    protected $pemesananModel;

    public function __construct()
    {
        $this->pemesananModel = new PemesananModel();
    }

    // METHOD: Menampilkan form pemesanan
    public function form($paket_id)
    {
        $paket_info = [
            1 => 'Paket Super',
            2 => 'Paket Superplus',
            3 => 'Paket Bundle',
        ];

        $data = [
            'paket_id' => $paket_id,
            'nama_paket' => $paket_info[$paket_id] ?? 'Paket Tidak Ditemukan'
        ];

        return view('form_pemesanan', $data);
    }

    // METHOD: Menyimpan data dari form pemesanan
     public function simpan()
    {
        // Pastikan Anda mengambil user_id dari sesi dengan benar
        $userId = session()->get('user_id'); 

        // Jika user_id tidak ditemukan di sesi, kembalikan ke halaman login
        if (!$userId) {
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        $data = [
            'paket_id' => $this->request->getPost('paket_id'),
            'nama'     => $this->request->getPost('nama'),
            'no_hp'    => $this->request->getPost('no_hp'),
            'alamat'   => $this->request->getPost('alamat'),
            'pesan'    => $this->request->getPost('pesan'),
            'user_id'  => $userId
        ];

        $this->pemesananModel->insert($data);

        // Baris di bawah ini adalah yang mengarahkan pengguna ke halaman daftar pesanan
        return redirect()->to(base_url('pemesanan/daftar'))->with('success', 'Pemesanan Anda berhasil kami terima!');
    }

    // METHOD: Menampilkan daftar pesanan user
    public function daftar()
    {
        $userId = session()->get('user_id');

        $data['pemesanan'] = $this->pemesananModel
                                    ->where('user_id', $userId)
                                    ->orderBy('created_at', 'DESC')
                                    ->findAll();
        
        return view('daftar_pemesanan', $data);
    }
    
    // METHOD BARU: Menampilkan form edit pesanan
    public function edit($id = null)
    {
        $userId = session()->get('user_id');
        $pesanan = $this->pemesananModel->find($id);

        if (empty($pesanan) || $pesanan['user_id'] !== $userId) {
            return redirect()->to(base_url('pemesanan/daftar'))->with('error', 'Pesanan tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $paket_info = [1 => 'Paket Super', 2 => 'Paket Superplus', 3 => 'Paket Bundle'];

        $data = [
            'pesanan' => $pesanan,
            'nama_paket' => $paket_info[$pesanan['paket_id']] ?? 'Paket Tidak Diketahui'
        ];

        return view('edit_pemesanan', $data);
    }

    // METHOD BARU: Menyimpan perubahan dari form edit
    public function update()
    {
        $id = $this->request->getPost('id');
        $userId = session()->get('user_id');
        $pesanan = $this->pemesananModel->find($id);

        if (empty($pesanan) || $pesanan['user_id'] !== $userId) {
            return redirect()->to(base_url('pemesanan/daftar'))->with('error', 'Pesanan tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $data = [
            'nama'     => $this->request->getPost('nama'),
            'no_hp'    => $this->request->getPost('no_hp'),
            'alamat'   => $this->request->getPost('alamat'),
            'pesan'    => $this->request->getPost('pesan')
        ];

        $this->pemesananModel->update($id, $data);

        return redirect()->to(base_url('pemesanan/daftar'))->with('success', 'Pesanan berhasil diperbarui!');
    }

    // METHOD BARU: Menghapus pesanan
    public function hapus($id = null)
    {
        $userId = session()->get('user_id');
        $pesanan = $this->pemesananModel->find($id);

        if (empty($pesanan) || $pesanan['user_id'] !== $userId) {
            return redirect()->to(base_url('pemesanan/daftar'))->with('error', 'Pesanan tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $this->pemesananModel->delete($id);

        return redirect()->to(base_url('pemesanan/daftar'))->with('success', 'Pesanan berhasil dihapus.');
    }
}