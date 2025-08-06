<div class="tab-pane active" id="pelatihan-tab-pane" tabindex="0">
    <div class="konten">
        <div class="card">
            <img src="<?=base_url('uploads/pelatihann.jpg');?>" class="card-img-top" alt="Pelatihan Image">
        </div>
        <hr>
    </div>

    <section id="pelatihan" style="margin-left: 20px;">
        <!-- Header Section -->
        <header>
            <h1>Pelatihan</h1>
            <nav>
                <ul>
                    <li><a href="#pengenalan">Pengenalan Kesehatan Mental</a></li>
                    <li><a href="#types">Tipe-tipe Gangguan Kesehatan Mental</a></li>
                    <li><a href="#strategi">Strategi Mengelola Kesehatan Mental</a></li>
                    <li><a href="#program">Program Pelatihan</a></li>
                </ul>
            </nav>
            <hr>
        </header>

        <!-- Pengenalan Kesehatan Mental Section -->
        <section id="pengenalan" style="margin-left: 60px;">
            <h2>Pengenalan Kesehatan Mental</h2>
            <div class="text" style="margin-left: 35px;">
                <p><b>Kesehatan mental mengacu pada keadaan kesejahteraan emosional, psikologis, dan sosial seseorang.</b> Ini mempengaruhi cara kita berpikir, merasa, dan bertindak dalam kehidupan sehari-hari...</p>
                <div class="isi mental" style="margin: 0 80px;">
                    <ul>
                        <li><b>1. Kualitas Hidup:</b> Kesehatan mental yang baik berkontribusi pada kualitas hidup...</li>
                        <li><b>2. Hubungan yang Sehat:</b> Membangun hubungan yang sehat...</li>
                        <li><b>3. Produktivitas:</b> Kesehatan mental yang baik memungkinkan produktivitas yang lebih tinggi...</li>
                        <li><b>4. Penanganan Stres:</b> Mengelola stres lebih efektif...</li>
                        <li><b>5. Pencegahan Masalah Kesehatan:</b> Mencegah masalah fisik dan mental...</li>
                    </ul>
                </div>
                <p>Menjaga kesehatan mental sama pentingnya dengan menjaga kesehatan fisik...</p>
            </div>
        </section>

        <!-- Tipe-tipe Gangguan Kesehatan Mental Section -->
        <section id="types" style="margin-left: 60px;">
            <h2>Tipe-tipe Gangguan Kesehatan Mental</h2>
            <div class="tipe gangguan" style="margin: 0 80px;">
                <ul>
                    <li><b>Gangguan Kecemasan:</b> Kecemasan berlebihan yang mengganggu kehidupan sehari-hari.</li>
                    <li><b>Gangguan Depresi:</b> Perasaan sedih yang memengaruhi fungsi hidup sehari-hari.</li>
                    <li><b>Gangguan Bipolar:</b> Perubahan suasana hati dari mania ke depresi.</li>
                    <li><b>Gangguan Makan:</b> Makan tidak sehat yang mempengaruhi fisik dan mental.</li>
                    <li><b>Gangguan Stres Pascatrauma (PTSD):</b> Gangguan pasca-peristiwa traumatis.</li>
                </ul>
            </div>
        </section>

        <!-- Pelatihan Banner -->
        <div class="card bg-dark text-white">
            <img class="card-img" src="<?=base_url('uploads/posterr.png');?>" alt="Pelatihan Poster">
        </div>

        <!-- Strategi Mengelola Kesehatan Mental Section -->
        <section id="strategi" style="margin-left: 60px;">
            <h2>Strategi Mengelola Kesehatan Mental</h2>
            <p>Strategi untuk mengelola kesehatan mental melibatkan teknik berikut:</p>
            <div class="isi strat" style="margin: 0 80px;">
                <ul>
                    <li><b>1. Teknik Relaksasi dan Meditasi:</b> Mengurangi stres dengan meditasi dan yoga.</li>
                    <li><b>2. Aktivitas Fisik:</b> Olahraga teratur untuk suasana hati yang lebih baik.</li>
                    <li><b>3. Nutrisi Seimbang:</b> Diet yang mendukung kesehatan mental.</li>
                    <li><b>4. Tidur yang Cukup:</b> Rutinitas tidur yang cukup setiap malam.</li>
                    <li><b>5. Dukungan Sosial:</b> Berbicara dengan keluarga atau teman dekat.</li>
                </ul>
            </div>
        </section>

        <!-- Program Pelatihan Section -->
        <section id="program" style="margin-left: 60px;">
    <h2>Program Pelatihan</h2>
    <p>Pelatihan untuk meningkatkan kesehatan mental dan keterampilan.</p>
    <div class="pelatihancard">
        <div class="row">
            <div class="col-4">
                <div class="card">
                    <img src="<?= base_url('uploads/pelatihan1.jpg'); ?>" class="card-img-top" alt="Pelatihan 1">
                    <div class="card-body">
                        <h5 class="card-title">Pelatihan Gangguan Kecemasan</h5>
                        <p class="card-text">Pelatihan untuk mengurangi gejala kecemasan melalui teknik pernapasan.</p>
                       <a href="<?= base_url('pendaftaran'); ?>" class="btn btn-primary">Daftar</a>
                    </div>
                </div>
            </div>
            
            <div class="col-4">
                <div class="card">
                    <img src="<?= base_url('uploads/pelatihan2.jpg'); ?>" class="card-img-top" alt="Pelatihan 2">
                    <div class="card-body">
                        <h5 class="card-title">Pelatihan Gangguan Depresi</h5>
                        <p class="card-text">Terapi Kognitif Behavioral (CBT) untuk mengubah pola pikir negatif.</p>
                        <a href="<?= base_url('pendaftaran'); ?>" class="btn btn-primary">Daftar</a>
                    </div>
                </div>
            </div>

            <div class="col-4">
                <div class="card">
                    <img src="<?= base_url('uploads/pelatihan3.jpg'); ?>" class="card-img-top" alt="Pelatihan 3">
                    <div class="card-body">
                        <h5 class="card-title">Pelatihan Gangguan Bipolar</h5>
                        <p class="card-text">Pelatihan untuk mengenali dan mengatur perubahan suasana hati.</p>
                        <a href="<?= base_url('pendaftaran'); ?>" class="btn btn-primary">Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>