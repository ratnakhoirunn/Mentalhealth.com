<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - MentalHealth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <style>
        /* CSS untuk Sticky Footer */
        html, body {
            height: 100%;
            margin: 0;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        .main-content {
            flex: 1; /* Ini yang akan mendorong footer ke bawah */
        }

        /* CSS untuk konten halaman kontak */
        .contact-section {
            padding: 80px 0;
            background-color: #f8f9fa;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .contact-card {
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            background-color: #ffffff;
            height: 100%;
        }
        .contact-info ul {
            list-style: none;
            padding: 0;
        }
        .contact-info li {
            margin-bottom: 25px;
            display: flex;
            align-items: center;
        }
        .contact-info .icon {
            font-size: 1.5rem;
            color: #28a745;
            width: 40px;
        }
        .contact-info .info-text h5 {
            margin-bottom: 0;
            font-weight: 600;
            color: #343a40;
        }
        .contact-info .info-text p {
            margin-bottom: 0;
            color: #6c757d;
        }
        .contact-form .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }
        .contact-form .btn-primary {
            background-color: #28a745;
            border-color: #28a745;
        }
        .contact-form .btn-primary:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }
        .map-container {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="main-content">
        <div class="contact-section">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Hubungi Kami</h2>
                    <p class="text-muted">Kami siap mendengarkan keluh kesah Anda dan membantu Anda menuju kesehatan mental yang lebih baik.</p>
                </div>
                <div class="row">
                    <div class="col-md-5 mb-4">
                        <div class="map-container">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.309062334816!2d106.81229711476906!3d-6.223847995493393!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3d9a5b6c3d5%3A0x7d6a5e1c0c9e6d42!2sUniversitas%20Indonesia!5e0!3m2!1sen!2sid!4v1625068912345!5m2!1sen!2sid" width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                        <div class="contact-card contact-info">
                            <ul>
                                <li>
                                    <span class="icon"><i class="bi bi-geo-alt-fill"></i></span>
                                    <div class="info-text">
                                        <h5>Alamat</h5>
                                        <p>Jl. Jendral Sudirman No. 123, Jakarta Pusat</p>
                                    </div>
                                </li>
                                <li>
                                    <span class="icon"><i class="bi bi-telephone-fill"></i></span>
                                    <div class="info-text">
                                        <h5>Telepon</h5>
                                        <p>+62 812-3456-7890</p>
                                    </div>
                                </li>
                                <li>
                                    <span class="icon"><i class="bi bi-envelope-fill"></i></span>
                                    <div class="info-text">
                                        <h5>Email</h5>
                                        <p>info@mentalhealth.com</p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-7 mb-4">
                        <div class="contact-card contact-form">
                            <h4 class="mb-4 fw-bold">Kirim Pesan</h4>
                            <form>
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nama" name="nama">
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email">
                                </div>
                                <div class="mb-3">
                                    <label for="subjek" class="form-label">Subjek</label>
                                    <input type="text" class="form-control" id="subjek" name="subjek">
                                </div>
                                <div class="mb-3">
                                    <label for="pesan" class="form-label">Pesan</label>
                                    <textarea class="form-control" id="pesan" name="pesan" rows="5"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Kirim Pesan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </body>
</html>