<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="<?= base_url('css/style-profil.css');?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna</title>
</head>
<body>
    <div class="container">
        <h2>Profil Pengguna</h2>
        <h5 class="card-title">Nama: <?= $user['nama']; ?></h5>
        <p><strong>Email:</strong> <?= $user['email']; ?></p>
        <p><strong>Kota:</strong> <?= $user['kota']; ?></p>
        <p><strong>Alamat:</strong> <?= $user['alamat']; ?></p>
        
        <h3>Edit Profil</h3>
        <a href="<?= base_url('/profil/edit') ?>" class="btn btn-warning">Edit Profil</a>

        <h3>Hapus Akun</h3>
        <form action="<?= site_url('profil/delete_akun') ?>" method="POST">
            <button type="submit" onclick="return confirm('Apakah Anda yakin?')">Hapus Akun</button>
        </form>

        <a href="<?= site_url('logout') ?>" class="logout">Logout</a>
    </div>
</body>
</html>
