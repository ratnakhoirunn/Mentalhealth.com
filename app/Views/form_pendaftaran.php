<!DOCTYPE html>
<html>
<head>
    <title>Form Pendaftaran Pelatihan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Gaya kustom untuk mempercantik form */
        body {
            background-color: #f0f2f5; /* Warna latar belakang yang lebih soft */
            font-family: 'Poppins', sans-serif;
        }
        .form-container {
            max-width: 700px;
            margin: 50px auto;
            padding: 40px;
            background-color: #ffffff;
            border-radius: 15px; /* Sudut lebih melengkung */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); /* Bayangan yang lebih halus */
        }
        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .form-header h2 {
            font-weight: 700; /* Tebal */
            color: #2c3e50;
            margin-bottom: 10px;
        }
        .form-header p {
            color: #7f8c8d;
            font-size: 1em;
        }
        .form-control:focus {
            border-color: #3498db; /* Warna border saat fokus */
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
        }
        .btn-primary {
            background-color: #3498db; /* Warna biru yang lebih menarik */
            border-color: #3498db;
            font-weight: 600;
            padding: 10px 25px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #2980b9; /* Warna biru yang sedikit lebih gelap saat hover */
            border-color: #2980b9;
        }
    </style>
</head>
<body>
    <div class="container form-container">
        <div class="form-header">
            <h2>Form Pendaftaran Pelatihan</h2>
            <p>Silakan isi data diri dan unggah hasil skrining Anda untuk mendaftar.</p>
        </div>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success text-center" role="alert">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger text-center" role="alert">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('pendaftaran/simpan'); ?>" method="post" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
            </div>
            
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat Lengkap</label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
            </div>
            
            <div class="mb-3">
                <label for="no_hp" class="form-label">Nomor Handphone</label>
                <input type="tel" class="form-control" id="no_hp" name="no_hp" placeholder="Contoh: 081234567890" required>
            </div>
            
            <div class="mb-3">
                <label for="keluhan" class="form-label">Jelaskan Keluhan Anda</label>
                <textarea class="form-control" id="keluhan" name="keluhan" rows="5" required></textarea>
            </div>

            <div class="mb-4">
                <label for="skrining_foto" class="form-label">Unggah Foto Hasil Skrining</label>
                <input type="file" class="form-control" id="skrining_foto" name="skrining_foto" accept="image/*" required>
                <div class="form-text">Format file: JPG, PNG, atau GIF. Ukuran maksimal 1MB.</div>
            </div>
            
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
            </div>
        </form>
    </div>
</body>
</html>