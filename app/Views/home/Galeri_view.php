<style>
    .galeri-section {
        padding: 80px 0;
        background-color: #f8f9fa;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }
    .galeri-item {
        margin-bottom: 30px;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        cursor: pointer;
        border-radius: 8px; 
        overflow: hidden; 
    }
    .galeri-item:hover {
        transform: scale(1.03);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }
    .galeri-item img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        transition: opacity 0.3s ease-in-out;
    }
    .galeri-item img:hover {
        opacity: 0.9;
    }
    .galeri-item h5 {
        margin-top: 15px;
        font-weight: 600;
        color: #343a40;
        text-align: center;
    }
    .galeri-item p {
        color: #6c757d;
        font-size: 0.9rem;
        text-align: center;
        padding: 0 10px; /* Tambahkan padding agar teks tidak menempel */
    }
</style>

<div class="galeri-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Galeri Kegiatan</h2>
            <p class="text-muted">Lihat momen-momen terbaik dari berbagai event dan kegiatan kami.</p>
        </div>
        <div class="row gx-3 gy-4">
            <?php foreach ($fotos as $foto): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="galeri-item"
                         data-bs-toggle="modal"
                         data-bs-target="#imageModal"
                         data-bs-image="<?= base_url('uploads/' . $foto['foto']); ?>"
                         data-bs-title="<?= $foto['nama_event']; ?>"
                         data-bs-description="<?= $foto['deskripsi']; ?>">
                        <img src="<?= base_url('uploads/' . $foto['foto']); ?>"
                             alt="<?= $foto['nama_event']; ?>">
                        <h5 class="mt-3"><?= $foto['nama_event']; ?></h5>
                        <p><?= $foto['deskripsi']; ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="imageModalLabel"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <img src="" class="img-fluid" id="modalImage" alt="">
                        <p class="mt-3" id="modalDescription"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const imageModal = document.getElementById('imageModal')
    imageModal.addEventListener('show.bs.modal', event => {
        const item = event.relatedTarget
        
        // Ambil data dari elemen yang diklik
        const imageUrl = item.getAttribute('data-bs-image')
        const imageTitle = item.getAttribute('data-bs-title')
        const imageDescription = item.getAttribute('data-bs-description')
        
        // Perbarui konten modal
        const modalImage = imageModal.querySelector('#modalImage')
        const modalTitle = imageModal.querySelector('.modal-title')
        const modalDescription = imageModal.querySelector('#modalDescription')

        modalImage.src = imageUrl
        modalTitle.textContent = imageTitle
        modalDescription.textContent = imageDescription
    })
</script>