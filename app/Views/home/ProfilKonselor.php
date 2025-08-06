<?php
// Data konselor dengan foto yang berbeda
$konselors = [
    [
        'nama' => 'Dr. Budi Santoso, M.Psi',
        'foto' => 'uploads/dokter1.jpg', // Ganti dengan path foto Budi
        'spesialisasi' => 'Psikologi Klinis, Depresi & Kecemasan',
        'pengalaman' => '10 tahun pengalaman sebagai psikolog klinis. Praktik di Rumah Sakit Sehat Jiwa sejak 2018.',
        'edukasi' => 'S1 Psikologi (Universitas Indonesia), S2 Magister Profesi Psikologi (Universitas Gadjah Mada), S3 Psikologi Klinis (Universitas Padjadjaran).',
        'jadwal' => 'Senin, Rabu, Jumat (09.00 - 15.00)'
    ],
    [
        'nama' => 'Siti Aminah, S.Psi',
         'foto' => 'uploads/dokter2.jpeg', // Ganti dengan path foto Siti
        'spesialisasi' => 'Psikologi Anak & Remaja, Permasalahan Keluarga',
        'pengalaman' => '8 tahun pengalaman fokus pada perkembangan anak dan konseling keluarga. Aktif di berbagai seminar parenting.',
        'edukasi' => 'S1 Psikologi (Universitas Airlangga), Sertifikasi Konseling Anak & Remaja (Ikatan Psikolog Indonesia).',
        'jadwal' => 'Selasa, Kamis (13.00 - 18.00), Sabtu (10.00 - 14.00)'
    ],
    [
        'nama' => 'David Susanto, S.Psi',
         'foto' => 'uploads/dokter3.jpeg', // Ganti dengan path foto David
        'spesialisasi' => 'Konseling Karier & Pengembangan Diri',
        'pengalaman' => '5 tahun pengalaman di bidang konseling karier dan pengembangan profesional. Membantu lebih dari 500 klien.',
        'edukasi' => 'S1 Psikologi (Universitas Atma Jaya), Sertifikasi Career Coaching (Lembaga Pengembangan Diri Nasional).',
        'jadwal' => 'Senin, Selasa, Kamis (10.00 - 16.00)'
    ]
];
?>

<style>
    /* CSS hanya berlaku di dalam div dengan ID profil-konselor-container */
    #profil-konselor-container {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        background-color: #f4f7f6;
        padding: 40px;
        color: #333;
    }
    
    .header-profil {
        text-align: center;
        margin-bottom: 40px;
    }

    /* Ukuran h1 diperkecil */
    .header-profil h1 {
        font-size: 2em;
        color: #198754; /* Warna hijau baru */
        margin-bottom: 10px;
    }

    .header-profil p {
        font-size: 1.2em;
        color: #6c757d;
    }

    .konselor-list {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        justify-content: center;
    }

    .konselor-card {
        background-color: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        text-align: center;
        width: calc(33% - 30px);
        transition: transform 0.3s ease-in-out;
        border: 1px solid #e9ecef;
    }
    
    .konselor-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    }

    .konselor-card img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 20px;
        border: 4px solid #198754; /* Warna border foto diganti hijau */
    }

    .konselor-card h3 {
        color: #198754; /* Warna judul konselor diganti hijau */
        font-size: 1.5em;
        margin-bottom: 5px;
    }

    .konselor-card .spesialisasi {
        display: inline-block;
        background-color: #e6f7e6; /* Warna latar belakang tag diganti hijau muda */
        color: #198754; /* Warna teks tag diganti hijau */
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.9em;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .konselor-card .detail-konselor {
        text-align: left;
        margin-top: 20px;
    }

    .konselor-card .detail-konselor strong {
        color: #198754; /* Warna label diganti hijau */
    }
    
    .konselor-card .detail-konselor p {
        margin: 5px 0;
        line-height: 1.6;
        color: #555;
    }

    /* Media queries untuk tampilan responsif */
    @media (max-width: 992px) {
        .konselor-card {
            width: calc(50% - 30px);
        }
    }

    @media (max-width: 768px) {
        .konselor-card {
            width: 100%;
        }
    }
</style>
   <div id="profil-konselor-container">
    <div class="header-profil">
        <h1>Tim Konselor Profesional Kami</h1>
        <p>Kenali para ahli yang siap membantu Anda mencapai kesehatan mental yang lebih baik.</p>
    </div>

    <div class="konselor-list">
        <?php foreach ($konselors as $konselor): ?>
            <div class="konselor-card">
                <img src="<?= base_url($konselor['foto']); ?>" alt="Foto <?php echo $konselor['nama']; ?>">
                <h3><?php echo $konselor['nama']; ?></h3>
                <span class="spesialisasi"><?php echo $konselor['spesialisasi']; ?></span>
                
                <div class="detail-konselor">
                    <p><strong>Pengalaman:</strong> <?php echo $konselor['pengalaman']; ?></p>
                    <p><strong>Edukasi:</strong> <?php echo $konselor['edukasi']; ?></p>
                    <p><strong>Jadwal:</strong> <?php echo $konselor['jadwal']; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>