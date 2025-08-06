<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class ProfilKonselorController extends BaseController
{
    public function ProfilKonselor()
    {
        // Konselor
        echo view('layout/header');
        echo view('home/ProfilKonselor'); // Konten Profil Konselor
        echo view('layout/footer');
    }

}
