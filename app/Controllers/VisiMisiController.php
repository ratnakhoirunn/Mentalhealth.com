<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class VisiMisiController extends BaseController
{
    public function VisiMisi()
    {
        // Konselor
        echo view('layout/header');
        echo view('home/VisiMisi'); // Visi Misi
        echo view('layout/footer');
    }
}

