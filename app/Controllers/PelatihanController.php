<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class PelatihanController extends BaseController
{
    public function Pelatihan()
    {
        // Pelatihan
        echo view('layout/header');
        echo view('home/Pelatihan'); // Konten Pelatihan
        echo view('layout/footer');
    }

}
