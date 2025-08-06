<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class TentangKamiController extends BaseController
{
    public function TentangKami()
    {
        // Tentang Kami
        echo view('layout/header');
        echo view('home/TentangKami'); // Konten Tentang Kami
        echo view('layout/footer');
    }

}
