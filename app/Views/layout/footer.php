
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <img src="<?= base_url('uploads/iconlogo1.png'); ?>" class="card-img" alt="Logo Mental Health">
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url(); ?>">Beranda</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" id="konselingDropdown" data-bs-toggle="dropdown" href="#">Konseling</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?= base_url('home/LifeCoach'); ?>">Life Coaching</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('home/TerapiOnline'); ?>">Terapi Online</a></li>
                                <li><a class="dropdown-item" href="<?= base_url('home/KonselingIndividu'); ?>">Konseling Individu</a></li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('home/ProfilKonselor'); ?>">Profil Konseler</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('home/Pelatihan'); ?>">Pelatihan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('home/Artikel'); ?>">Artikel</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('home/Komunitas'); ?>">Komunitas</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('home/Testimoni'); ?>">Testimoni</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('home/TentangKami'); ?>">Tentang Kami</a>
                        </li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Follow Us</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" target="_blank"><i class="bi bi-facebook"></i> Facebook</a></li>
                        <li><a href="#" target="_blank"><i class="bi bi-twitter"></i> Twitter</a></li>
                        <li><a href="#" target="_blank"><i class="bi bi-instagram"></i> Instagram</a></li>
                        <li><a href="#" target="_blank"><i class="bi bi-youtube"></i> YouTube</a></li>
                    </ul>
                </div>
            </div>
            <hr>
            <p class="text-center">&copy; <?= date('Y'); ?> Mentality Company |Design by Ratna Khoirun Nisa.</p>
        </div>
    </footer>
    <script type="text/javascript" src="<?= base_url('bootstrap-5.3.3-dist/js/bootstrap.bundle.min.js') ?>"></script>
    </body>
</html>