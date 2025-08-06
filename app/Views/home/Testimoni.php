<?php
// Data testimoni (diletakkan langsung di view)
$testimonis = [
    [
        'nama' => 'Andi Pratama',
        'foto' => base_url('uploads/testimoni1.jpeg'), // Tambahkan base_url() di sini
        'testimoni' => 'Layanan konseling di sini sangat membantu saya mengatasi kecemasan. Konselornya sangat profesional dan empatik.',
        'rating' => 5
    ],
    [
        'nama' => 'Maya Sari',
        'foto' => base_url('uploads/testimoni2.jpeg'), // Tambahkan base_url() di sini
        'testimoni' => 'Saya merasa lebih percaya diri setelah mengikuti sesi pengembangan diri. Pengetahuan yang diberikan sangat praktis dan mudah diterapkan.',
        'rating' => 4
    ],
    [
        'nama' => 'Budi Santoso',
        'foto' => base_url('uploads/testimoni3.jpeg'), // Tambahkan base_url() di sini
        'testimoni' => 'Tim konselornya luar biasa. Mereka memberikan dukungan yang saya butuhkan saat melewati masa sulit. Sangat direkomendasikan.',
        'rating' => 5
    ]
];
?>

<style>
    /* CSS Kustom untuk Tampilan Testimoni */
    .testimonial-section {
        padding: 60px 0;
        background-color: #f8f9fa; /* Warna latar belakang lembut */
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    .testimonial-header {
        text-align: center;
        margin-bottom: 50px;
        color: #2c3e50;
    }
    
    .testimonial-header h2 {
        font-weight: 700;
        margin-bottom: 10px;
    }

    .testimonial-cards-container {
        display: flex;
        flex-wrap: wrap;
        gap: 30px;
        justify-content: center;
    }
    
    .testimonial-card {
        background-color: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        text-align: center;
        width: 100%;
        max-width: 350px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .testimonial-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    }
    
    .testimonial-photo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin: 0 auto 15px;
        border: 3px solid #3498db; /* Warna border foto */
    }
    
    .testimonial-text {
        font-style: italic;
        color: #555;
        margin-bottom: 15px;
    }
    
    .testimonial-author {
        font-weight: 600;
        color: #2c3e50;
    }
    
    .testimonial-rating .star {
        color: #f39c12; /* Warna kuning untuk bintang */
        font-size: 1.2em;
    }
    
    /* Media queries untuk tampilan responsif */
    @media (max-width: 768px) {
        .testimonial-cards-container {
            flex-direction: column;
            align-items: center;
        }
        .testimonial-card {
            max-width: 90%;
        }
    }
</style>

<section class="testimonial-section">
    <div class="testimonial-header">
        <h2>Apa Kata Mereka?</h2>
        <p>Pendapat dari para klien kami yang telah merasakan manfaatnya.</p>
    </div>

    <div class="testimonial-cards-container">
        <?php foreach ($testimonis as $testimoni): ?>
            <div class="testimonial-card">
                <img src="<?= $testimoni['foto']; ?>" alt="Foto <?php echo $testimoni['nama']; ?>" class="testimonial-photo">
                
                <p class="testimonial-text">"<?php echo $testimoni['testimoni']; ?>"</p>
                
                <p class="testimonial-author">- <?php echo $testimoni['nama']; ?></p>
                
                <div class="testimonial-rating">
                    <?php for ($i = 0; $i < $testimoni['rating']; $i++): ?>
                        <span class="star">&#9733;</span>
                    <?php endfor; ?>
                    <?php for ($i = 0; $i < 5 - $testimoni['rating']; $i++): ?>
                        <span class="star" style="color: #ccc;">&#9733;</span>
                    <?php endfor; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>