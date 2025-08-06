<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class KomunitasController extends BaseController
{
    public function Komunitas()
    {
        // Komunitas
        echo view('layout/header');
        echo view('home/Komunitas'); // Konten Komunitas
        echo view('layout/footer');
    }

}
