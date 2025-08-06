<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Galeri extends Controller
{
    public function index()
    {
        $data['fotos'] = [
            [
                'nama_event' => 'Seminar Kesehatan Mental',
                'foto' => 'galeri1.jpeg',
                'deskripsi' => 'Sebuah seminar interaktif yang membahas pentingnya menjaga kesehatan mental di lingkungan kerja. Dihadiri oleh para profesional dan mahasiswa.'
            ],
            [
                'nama_event' => 'Workshop Pengembangan Diri',
                'foto' => 'galeri31.jpeg',
                'deskripsi' => 'Peserta workshop belajar teknik-teknik praktis untuk meningkatkan kepercayaan diri dan mengelola emosi secara efektif.'
            ],
            [
                'nama_event' => 'Webinar Atasi Stres',
                'foto' => 'galeri11.jpeg',
                'deskripsi' => 'Webinar daring yang memberikan tips dan strategi ampuh untuk mengatasi stres sehari-hari dengan metode yang sehat.'
            ],
            [
                'nama_event' => 'Sesi Konseling Kelompok',
                'foto' => 'galeri4.jpeg',
                'deskripsi' => 'Momen kebersamaan dalam sesi konseling kelompok, di mana peserta saling berbagi pengalaman dan memberikan dukungan satu sama lain.'
            ],
            [
                'nama_event' => 'Seminar Karier',
                'foto' => 'galeri5.jpg',
                'deskripsi' => 'Seminar yang membantu para peserta mempersiapkan diri untuk dunia kerja, mulai dari pembuatan CV hingga wawancara.'
            ],
            [
                'nama_event' => 'Diskusi Buku',
                'foto' => 'galeri6.jpg',
                'deskripsi' => 'Sebuah acara santai di mana komunitas berbagi insight dan pandangan dari buku-buku yang telah mereka baca.'
            ],
            [
                'nama_event' => 'Pelatihan Kepemimpinan',
                'foto' => 'galeri7.jpeg',
                'deskripsi' => 'Pelatihan intensif yang dirancang untuk mengasah kemampuan kepemimpinan dan manajemen tim.'
            ],
            [
                'nama_event' => 'Sesi Meditasi',
                'foto' => 'galeri8.jpg',
                'deskripsi' => 'Sesi meditasi yang menenangkan untuk membantu peserta menemukan kedamaian batin dan mengurangi kecemasan.'
            ],
        ];

        return view('layout/header') . view('home/galeri_view', $data) . view('layout/footer');
    }
}