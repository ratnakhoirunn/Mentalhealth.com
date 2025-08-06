<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class ArtikelController extends BaseController
{
    public function artikel()
    {
    echo view('layout/header'); 
    echo view('home/Artikel'); 
    echo view('layout/footer'); 
    }
}
