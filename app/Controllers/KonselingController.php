<?php

namespace App\Controllers;

use App\Models\KonselingModel;

class KonselingController extends BaseController
{
    protected $KonselingModel;

    // Tampilkan data
    public function index()
    {
        echo view('/layout/header');
        echo view('/home/KonselingIndividu');
        echo view('/layout/footer');

    }
}