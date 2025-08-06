<div class="tab-pane show active" id="beranda-tab-pane" tabindex="0">
    <!-- Section: Image Banner -->
    <div class="body">
        <div class="row">
            <img src="<?= base_url('uploads/beranda.jpg'); ?>" class="img-fluid full-image" alt="Banner">
        </div>
    </div>

    <!-- Section: Tracker Kesejahteraan -->
    <div class="body2" style="margin-top: 100px;">
        <div class="row">
            <div class="col-md-8">
                <h1 class="title" style="margin-left: 80px;">Tracker Kesejahteraan</h1>
                <div class="isitracker" style="margin: 0 80px;">
                    Selamat datang di Tracker Kesejahteraan Pribadi Anda! <br> Berikut adalah beberapa aspek utama yang akan kami identifikasi:
                </div>

                <div class="aspek-container">
                    <div class="row">
                        <!-- Kesehatan Fisik Card -->
                        <div class="col-md-3">
                            <div class="aspek-card">
                                <a href="#" class="nav-link">
                                    <i class="bi bi-heart" style="font-size: 36px; color: #ff69b4;"></i>
                                    <p style="text-align: center;">Kesehatan Fisik</p>
                                </a>
                            </div>
                        </div>
                        <!-- Kesehatan Mental Card -->
                        <div class="col-md-3">
                            <div class="aspek-card">
                                <a href="#" class="nav-link">
                                    <i class="bi bi-emoji-angry" style="font-size: 36px; color: #33ccff;"></i>
                                    <p style="text-align: center;">Kesehatan Mental</p>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <!-- Hubungan Sosial Card -->
                        <div class="col-md-3">
                            <div class="aspek-card">
                                <a href="#" class="nav-link">
                                    <i class="bi bi-globe" style="font-size: 36px; color: #66cc00;"></i>
                                    <p style="text-align: center;">Hubungan Sosial</p>
                                </a>
                            </div>
                        </div>
                        <!-- Produktivitas Card -->
                        <div class="col-md-3">
                            <div class="aspek-card">
                                <a href="#" class="nav-link">
                                    <i class="bi bi-clock-history" style="font-size: 36px; color: #ff9900;"></i>
                                    <p style="text-align: center;">Produktivitas</p>
                                </a>
                            </div>
                        </div>
                        <!-- Waktu Luang Card -->
                        <div class="col-md-3">
                            <div class="aspek-card">
                                <a href="#" class="nav-link">
                                    <i class="bi bi-cup-hot" style="font-size: 36px; color: #cc66ff;"></i>
                                    <p style="text-align: center;">Waktu Luang</p>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Image on the right -->
            <div class="col-4">
                <img src="<?= base_url('uploads/happy.png'); ?>" class="img-fluid" alt="Happy Image">
            </div>
        </div>
    </div>

    <hr>

    <!-- Section: Highlight -->
    <div class="body3">
        <div class="highlightt">
            <h1>HIGHLIGHT</h1>
            <div class="row">
                <!-- Highlight 1 Card -->
                <div class="col-lg-6">
                    <div class="card" style="margin-bottom: 20px;">
                        <img src="<?= base_url('uploads/highlight1.jpg'); ?>" class="card-img-top" alt="Highlight 1">
                        <div class="card-body">
                            <a href="#" class="nav-link">
                                <p>Dampak Ketidakharmonisan keluarga terhadap mental anak</p>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Highlight 2 Card -->
                <div class="col-lg-6">
                    <div class="card">
                        <img src="<?= base_url('uploads/highlight2.jpg'); ?>" class="card-img-top" alt="Highlight 2">
                        <div class="card-body">
                            <a href="#" class="nav-link">
                                <p>Ancaman MEDIA SOSIAL terhadap kesehatan Mental</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Section: Focus -->
    <div class="containerr" style="margin-top: 50px;">
        <h1 class="titlee">FOKUS</h1>
        <div class="fokus" style="margin: 0 80px;">
            <p>Selain Tracker Kesejahteraan Pribadi, kami juga menyediakan berbagai fitur lainnya yang dirancang untuk mendukung kebutuhan Anda secara menyeluruh.</p>
        </div>

        <hr>

        <div class="card-containerr">
            <!-- Kelas Langsung Card -->
            <div class="cardd">
                <i class="bi bi-camera-video"></i>
                <h3>Kelas Langsung</h3>
                <p>Sesi langsung dengan instruktur atau Konselor</p>
                <p>Konsultasi, Tanya jawab serta Dukungan Langsung</p>
            </div>

            <!-- Audiobook Card -->
            <div class="cardd">
                <i class="bi bi-headphones"></i>
                <h3>Audiobook</h3>
                <p>Audio Terapi, Relaksasi, Meditasi, Inspiratif, Binarual</p>
                <p>Solusi menenangkan diri melalui audio</p>
            </div>

            <!-- Notifikasi Kesehatan Card -->
            <div class="cardd">
                <i class="bi bi-bell"></i>
                <h3>Notifikasi Kesehatan</h3>
                <p>Timeline Kesehatan</p>
                <p>Notifikasi pengingat penjaga Kesehatan</p>
            </div>
        </div>
    </div>
</div>
