<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class TestimoniController extends BaseController
{
    public function Testimoni()
    {
        // Konselor
        echo view('layout/header');
        echo view('home/Testimoni'); // Visi Misi
        echo view('layout/footer');
    }
}

