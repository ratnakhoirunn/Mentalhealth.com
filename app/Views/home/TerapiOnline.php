<div class="tab-pane active" id="TerapiOnline" role="tabpanel" aria-labelledby="TerapiOnline-tab">
    <div class="terapionline">
        <div class="row">
            <div class="col-md-8 col-lg-9"> <div class="konten">
                    <div class="card">
                        <img src="<?= base_url('uploads/banner.jpg'); ?>" class="card-img-top" alt="Banner Terapi Online">
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-lg-3"> <div class="card">
                    <div class="card-header">Apa itu Terapi Online</div>
                    <div class="card-body text-info">
                        <h5 class="card-title">Pentingnya Terapi Online</h5>
                        <p class="card-text">Terapi online menawarkan fleksibilitas waktu dan lokasi, sehingga Anda dapat menyesuaikan sesi terapi dengan jadwal Anda yang sibuk.</p>
                    </div>
                </div>
            </div>
        </div>

        <h5 class="card-title mt-5">Ambil Tes Kesehatan Mental</h5> <p class="card-text">Pemeriksaan kilat, hasil instan.</p>

        <div class="row">
            <?php 
            $tests = [
                ['image' => '2.png', 'title' => 'Terapi Depresi', 'text' => 'Hasil adaptasi tes PHQ-9 untuk mengecek & mengukur gejala depresi.'],
                ['image' => '3.png', 'title' => 'Terapi Kecemasan', 'text' => 'Hasil adaptasi tes GAD-7 untuk mengecek & mengukur gejala kecemasan.'],
                ['image' => '5.png', 'title' => 'Terapi Stres', 'text' => 'Pemeriksaan singkat untuk mengurangi dan mencegah tingkat stresmu.'],
                ['image' => '4.png', 'title' => 'Terapi Calmdown', 'text' => 'Terapi ketenangan mental yang membuat pikiran anda tenang.']
            ];

            foreach ($tests as $test) { ?>
                <div class="col-md-3 mb-4"> <div class="card h-100"> <img src="<?= base_url('uploads/'.$test['image']); ?>" class="card-img-top" alt="<?= $test['title']; ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= $test['title']; ?></h5>
                            <p class="card-text"><?= $test['text']; ?></p>
                            <a href="#" class="btn btn-primary mt-auto">Ambil Tes</a> </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>