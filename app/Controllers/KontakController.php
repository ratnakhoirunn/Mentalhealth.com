<?php

namespace App\Controllers;

use CodeIgniter\Controller;

// Pastikan nama class sama persis dengan nama file
class KontakController extends BaseController
{
    // Pastikan nama method adalah 'index'
    public function index()
    {
        return view('layout/header') . view('home/kontak') . view('layout/footer');
    }
}