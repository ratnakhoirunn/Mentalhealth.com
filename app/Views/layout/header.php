<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="<?= base_url('bootstrap-5.3.3-dist/css/bootstrap.min.css'); ?>">
        <link rel="stylesheet" href="<?= base_url('bootstrap-icons-1.11.3/font/bootstrap-icons.css'); ?>">
        <link rel="stylesheet" href="<?= base_url('css/utama.css'); ?>">
        <link rel="stylesheet" href="<?= base_url('css/style.css'); ?>">
        <link rel="stylesheet" href="<?= base_url('css/style-konselingindividu.css'); ?>">
        <title>MentalHealth</title>
    </head>
    <body>
        <header>
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow">
                <div class="container">
                    <a class="navbar-brand" href="<?= base_url(); ?>">
                        <img src="<?= base_url('uploads/logonew.png'); ?>" alt="Mental Health Logo" class="img-fluid">
                    </a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav ml-auto">
                            <?php if (session()->has('user_id')): ?>
                                <li class="nav-item"><a class="nav-link" href="<?= base_url('profil'); ?>">Profil</a></li>
                                <li class="nav-item"><a class="nav-link" href="<?= base_url('logout'); ?>">Logout</a></li>
                            <?php else: ?>
                                <li class="nav-item"><a class="nav-link btn btn-outline-primary" href="<?= base_url('login'); ?>">Login</a></li>
                                <li class="nav-item"><a class="nav-link btn btn-outline-success" href="<?= base_url('register'); ?>">Daftar</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </nav>

            <ul class="nav nav-tabs mt-3">
                <li class="nav-item">
                    <a class="nav-link active" href="<?= base_url(); ?>">Beranda</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Konseling</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="<?= base_url('home/LifeCoach'); ?>">Life Coaching</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('home/TerapiOnline'); ?>">Terapi Online</a></li>
                        <li><a class="dropdown-item" href="<?= base_url('home/KonselingIndividu'); ?>">Konseling Individu</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/home/VisiMisi'); ?>">Visi Misi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/home/ProfilKonselor'); ?>">Profil Konseler</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/home/Pelatihan'); ?>">Pelatihan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/home/Artikel'); ?>">Artikel</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/home/Komunitas'); ?>">Komunitas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/home/Testimoni'); ?>">Testimoni</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/home/TentangKami'); ?>">Tentang Kami</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('/home/Galeri'); ?>">Galeri</a>
                </li>
                <li class="nav-item">
                     <a class="nav-link" href="<?= base_url('home/kontak'); ?>">Kontak</a>
                    
                </li>

                <?php if (session()->has('user_id')): ?>
                <li class="nav-item">
                   <a class="nav-link btn btn-primary text-black" href="<?= base_url('pemesanan/daftar'); ?>">Pemesanan</a>
                </li>
                <?php endif; ?>
            </ul>
        </header>

    