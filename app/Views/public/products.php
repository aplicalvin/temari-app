<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<style>
    /* ===== THEME COLOR TEMARI ===== */
    :root {
        --primary: #C68642;
        --dark: #1A1A1A;
        --light: #F9F7F3;
        --accent: #7E8F4E;
    }

    /* ===== HEADER SECTION ===== */
    .page-header {
        background: linear-gradient(rgba(26,26,26,0.75), rgba(26,26,26,0.75)),
            url('https://images.unsplash.com/photo-1600508774630-c0f49e6ed2c0?auto=format&fit=crop&w=1920&q=80');
        background-size: cover;
        background-position: center;
        color: var(--light);
        text-align: center;
        padding: 120px 20px;
        border-radius: 0 0 60px 60px;
        margin-bottom: 4rem;
    }

    .page-header h1 {
        font-weight: 800;
        letter-spacing: 2px;
        font-size: 3rem;
    }

    .page-header p {
        color: #ddd;
        font-size: 1.1rem;
    }

    /* ===== PRODUCT CARD ===== */
    .card {
        border: none;
        border-radius: 18px;
        transition: all 0.3s ease;
        background-color: var(--light);
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 22px rgba(0,0,0,0.12);
    }

    .card img {
        border-radius: 18px 18px 0 0;
        object-fit: cover;
    }

    .card-title {
        font-weight: 700;
        color: var(--dark);
    }

    .card-subtitle {
        color: var(--primary);
        font-weight: 600;
    }

    .btn-outline-primary {
        color: var(--primary);
        border-color: var(--primary);
        font-weight: 600;
        border-radius: 10px;
        transition: all .3s;
    }

    .btn-outline-primary:hover {
        background-color: var(--primary);
        color: #fff;
    }

    /* ===== WHATSAPP CTA SECTION ===== */
    .order-section {
        background-color: var(--dark);
        border-radius: 30px;
        padding: 3.5rem;
        text-align: center;
        color: #fff;
        margin-top: 6rem;
        background-image: url('https://www.transparenttextures.com/patterns/paper-fibers.png');
    }

    .order-section h3 {
        font-weight: 800;
        color: var(--primary);
    }

    .btn-success {
        background-color: #25D366;
        border: none;
        font-weight: 600;
        padding: 0.9rem 2.2rem;
        border-radius: 50px;
        transition: all .3s ease;
    }

    .btn-success:hover {
        background-color: #1ebe5b;
        transform: translateY(-3px);
    }

    /* ===== MODAL DETAIL ===== */
    .modal-content {
        border-radius: 20px;
        border: none;
        overflow: hidden;
    }

    .modal-header {
        background-color: var(--primary);
        color: white;
        border-radius: 20px 20px 0 0;
    }

    .modal-title {
        font-weight: 700;
        letter-spacing: 1px;
    }

    .modal-body h2 {
        color: var(--dark);
        font-weight: 800;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .page-header {
            padding: 80px 20px;
            border-radius: 0 0 30px 30px;
        }
        .page-header h1 {
            font-size: 2.2rem;
        }
    }
</style>

<!-- ===== HEADER ===== -->
<div class="page-header">
    <h1 class="display-4">Produk Temari</h1>
    <p class="lead">Gula cair alami dari tebu pilihan — manis sehat, serbaguna, dan siap pakai.</p>
</div>

<div class="container">
    <div class="row g-4">
        <?php foreach ($products as $product) : ?>
        <div class="col-md-4 col-lg-3">
            <div class="card h-100 shadow-sm">
                <img src="<?= base_url('uploads/products/' . $product->image) ?>" 
                     class="card-img-top" 
                     alt="<?= esc($product->name) ?>" 
                     style="height: 220px; width:100%; object-fit: cover;">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= esc($product->name) ?></h5>
                    <p class="text-muted small mb-1"><?= esc($product->category_name) ?></p>
                    <h6 class="card-subtitle mb-3">Rp <?= number_format($product->price_per_kg, 0, ',', '.') ?> / Kg</h6>

                    <button type="button" 
                            class="btn btn-outline-primary mt-auto btn-detail" 
                            data-bs-toggle="modal" 
                            data-bs-target="#detailModal"
                            data-id="<?= $product->id ?>">
                        <i class="bi bi-eye me-1"></i> Lihat Detail
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- ===== CTA WHATSAPP ===== -->
    <div class="order-section mt-5">
        <h3 class="fw-bold mb-3">Ingin Pesan Langsung?</h3>
        <p class="mb-4">Hubungi kami melalui WhatsApp untuk pemesanan cepat dan konsultasi produk.</p>
        <?php 
            $wa = $wa_number;
            if (substr($wa, 0, 1) === '0') { $wa = '62' . substr($wa, 1); }
        ?>
        <a href="https://wa.me/<?= $wa ?>?text=Halo%20Temari,%20saya%20tertarik%20dengan%20produk%20Anda." 
           class="btn btn-success btn-lg shadow-lg">
            <i class="bi bi-whatsapp me-2"></i> Pesan via WhatsApp
        </a>
    </div>
</div>

<!-- ===== MODAL DETAIL ===== -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">Detail Produk</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row align-items-center">
            <div class="col-md-5 mb-3 mb-md-0 text-center">
                <img id="modal-product-image" src="https://via.placeholder.com/400" class="img-fluid rounded shadow-sm" alt="Produk">
            </div>
            <div class="col-md-7">
                <h2 id="modal-product-name">Nama Produk</h2>
                <h5 id="modal-product-category" class="text-muted">Kategori</h5>
                <h3 id="modal-product-price" class="text-primary my-3">Rp 0 / Kg</h3>
                <p id="modal-product-description" class="lh-lg">Deskripsi produk akan muncul di sini...</p>
            </div>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const detailModal = document.getElementById('detailModal');

    const modalImage = document.getElementById('modal-product-image');
    const modalName = document.getElementById('modal-product-name');
    const modalCategory = document.getElementById('modal-product-category');
    const modalPrice = document.getElementById('modal-product-price');
    const modalDescription = document.getElementById('modal-product-description');

    const detailUrl = "<?= site_url('product/detail/') ?>";

    detailModal.addEventListener('show.bs.modal', async (event) => {
        const button = event.relatedTarget;
        const productId = button.getAttribute('data-id');

        modalName.textContent = 'Memuat...';
        modalImage.src = 'https://via.placeholder.com/400';

        try {
            const response = await fetch(detailUrl + productId);
            if (!response.ok) throw new Error('Produk tidak ditemukan');
            const product = await response.json();

            modalName.textContent = product.name;
            modalCategory.textContent = product.category_name;
            modalPrice.textContent = `Rp ${Number(product.price_per_kg).toLocaleString('id-ID')} / Kg`;
            modalDescription.textContent = product.description;
            modalImage.src = product.image_url;
        } catch (error) {
            modalName.textContent = 'Gagal memuat data';
            console.error(error);
        }
    });
});
</script>
<?= $this->endSection() ?>
