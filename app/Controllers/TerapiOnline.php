<?php

namespace App\Controllers;

use CodeIgniter\Controller;

// Pastikan nama class sama persis dengan nama file
class TerapiOnline extends Controller
{
    // Pastikan nama method sama dengan yang dipanggil di route
    public function TerapiOnline()
    {
        return view('layout/header') . view('home/TerapiOnline') . view('layout/footer');
    }
}