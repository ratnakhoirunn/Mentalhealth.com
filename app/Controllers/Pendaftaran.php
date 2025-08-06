<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\PendaftaranModel; // Pastikan Anda sudah membuat model ini

class Pendaftaran extends Controller
{
    public function index()
    {
        // Menampilkan view form pendaftaran
        return view('form_pendaftaran');
    }

    public function simpan()
    {
        // Memuat helper form dan file
        helper(['form', 'url']);

        // Mengambil data dari form
        $data = [
            'nama'      => $this->request->getPost('nama'),
            'alamat'    => $this->request->getPost('alamat'),
            'no_hp'     => $this->request->getPost('no_hp'),
            'keluhan'   => $this->request->getPost('keluhan'),
            'skrining_foto' => '', // Default kosong, akan diisi setelah upload
        ];

        // Validasi form (opsional tapi sangat disarankan)
        $rules = [
            'nama'          => 'required',
            'alamat'        => 'required',
            'no_hp'         => 'required|numeric',
            'keluhan'       => 'required',
            'skrining_foto' => 'uploaded[skrining_foto]|max_size[skrining_foto,1024]|is_image[skrining_foto]',
        ];

        if (!$this->validate($rules)) {
            // Jika validasi gagal, kembali ke form dengan pesan error
            return redirect()->to(base_url('pendaftaran'))->withInput()->with('error', $this->validator->listErrors());
        }

        // Proses upload file
        $file = $this->request->getFile('skrining_foto');
        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName(); // Memberi nama file secara acak
            $file->move('uploads/', $newName); // Pindahkan file ke folder 'uploads'
            $data['skrining_foto'] = $newName; // Simpan nama file ke array data
        } else {
            // Jika upload gagal, kembali ke form
            return redirect()->to(base_url('pendaftaran'))->withInput()->with('error', 'Gagal mengunggah foto skrining.');
        }

        // Simpan data ke database menggunakan Model
        $model = new PendaftaranModel();
        $model->insert($data);

        // Berikan notifikasi sukses dan kembali ke halaman form
        return redirect()->to(base_url('pendaftaran'))->with('success', 'Pendaftaran berhasil! Terima kasih.');
    }
}