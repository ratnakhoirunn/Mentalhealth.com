<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class LifeCoachController extends BaseController
{


    public function LifeCoach()
    {
        // LifeCoach
        echo view('layout/header');
        echo view('home/LifeCoach'); // Konten LifeCoach
        echo view('layout/footer');
    }

}
