<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'BerandaController::index');

// Login Logout
$routes->get('/login', 'LoginController::index');
$routes->post('/login', 'LoginController::login_process');
$routes->get('/logout', 'LoginController::logout');

// Register
$routes->get('register', 'RegisterController::index');
$routes->post('/register/register_process', 'RegisterController::register_process');

// Profil
$routes->get('/profil', 'ProfilController::index');
$routes->post('/profil/edit_profil', 'ProfilController::edit');
$routes->post('/profil/delete_akun', 'ProfilController::delete_akun');
$routes->get('/profil/edit', 'ProfilController::edit');
$routes->post('/profil/update', 'ProfilController::update');

// Konseling
$routes->get('/home/KonselingIndividu', 'KonselingController::index');

// Rute Konten
$routes->get('/home/TerapiOnline', 'TerapiOnline::TerapiOnline'); // Terapi Online
$routes->get('/home/LifeCoach', 'LifeCoachController::LifeCoach'); // LifeCoach Kami
$routes->get('/home/VisiMisi', 'VisiMisiController::VisiMisi'); // Visi Misi 
$routes->get('/home/ProfilKonselor', 'ProfilKonselorController::ProfilKonselor'); // ProfilKonselor 
$routes->get('/home/Pelatihan', 'PelatihanController::Pelatihan'); // Pelatihan 
$routes->get('/home/Artikel', 'ArtikelController::Artikel'); // Artikel
$routes->get('/home/Komunitas', 'KomunitasController::Komunitas'); // Komunitas
$routes->get('/home/Testimoni', 'TestimoniController::Testimoni'); // Testimoni
$routes->get('/home/TentangKami', 'TentangKamiController::TentangKami'); // Tentang Kami
$routes->get('/home/Galeri', 'Galeri::index');
$routes->get('/home/kontak', 'KontakController::index');

$routes->get('pendaftaran', 'Pendaftaran::index');
$routes->post('pendaftaran/simpan', 'Pendaftaran::simpan');

// Rute ini sekarang hanya bisa diakses oleh user yang sudah login
$routes->get('pemesanan/form/(:num)', 'Pemesanan::form/$1', ['filter' => 'auth']);

// Rute untuk memproses data dari form pemesanan
$routes->post('pemesanan/simpan', 'Pemesanan::simpan');

// Pastikan Anda memiliki rute untuk login
$routes->get('login', 'Auth::login');

$routes->get('pemesanan/daftar', 'Pemesanan::daftar', ['filter' => 'auth']);

// Rute untuk menampilkan form edit
$routes->get('pemesanan/edit/(:num)', 'Pemesanan::edit/$1', ['filter' => 'auth']);

// Rute untuk memproses data dari form edit
$routes->post('pemesanan/update', 'Pemesanan::update', ['filter' => 'auth']);

