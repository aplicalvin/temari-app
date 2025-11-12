<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>

<?php 
    $heroImage = $settings['hero_image'] ?? 'https://via.placeholder.com/800x800';
    if ($heroImage && $heroImage !== 'https://via.placeholder.com/800x800') {
        $heroImage = base_url('uploads/settings/' . $heroImage);
    }
?>

<style>
    /* ===== Hero Section ===== */
    .hero {
        background-color: #1a1a1a;
        color: #fff;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 4rem 0;
        overflow: hidden;
    }

    .hero h1 {
        font-size: 3.5rem;
        font-weight: 800;
        text-transform: uppercase;
        line-height: 1.2;
    }

    .hero p {
        font-size: 1.1rem;
        color: #ccc;
        margin-top: 1rem;
        max-width: 500px;
    }

    .hero .btn-main {
        background-color: #C68642;
        color: #fff;
        border-radius: 8px;
        padding: 0.8rem 2rem;
        font-weight: 600;
        border: none;
        transition: all .3s;
        text-decoration: none;
    }

    .hero .btn-main:hover {
        background-color: #7E8F4E;
        color: #fff;
    }

    .hero .btn-outline {
        color: #C68642;
        font-weight: 600;
        text-decoration: none;
        margin-left: 1.5rem;
    }

    .hero .btn-outline:hover {
        color: #fff;
    }

    .hero img {
        max-width: 100%;
        height: auto;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0); }
    }

    /* ===== Category Section ===== */
    .section-title {
        font-weight: 800;
        text-transform: uppercase;
        color: #6B3E26;
    }

    .card-category {
        background-color: #fff;
        border: none;
        border-radius: 1rem;
        transition: transform .3s ease;
    }

    .card-category:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.15);
    }

    /* ===== Testimonials ===== */
    .testimonial-card {
        background-color: #fff;
        border-radius: 1rem;
        border: none;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
</style>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <h1>Dari Tebu Asli,<br>Manis Alami.</h1>
                <p>Gula cair Temari diolah langsung dari lahan dan alat sendiri — menjaga kemurnian dan rasa alami khas gula merah Nusantara.</p>
                <div class="mt-4">
                    <a href="<?= site_url('products') ?>" class="btn-main">Pesan Sekarang</a>
                    <a href="<?= site_url('about') ?>" class="btn-outline">Tentang Kami</a>
                </div>
            </div>
            <div class="col-md-6 text-center mt-5 mt-md-0">
                <img src="<?= $heroImage ?>" alt="Temari Gula Cair" class="img-fluid">
            </div>
        </div>
    </div>
</section>

<!-- ================= KATEGORI ================= -->
<div class="container my-5">
    <h2 class="text-center mb-5 section-title">Kategori Pilihan</h2>
    <div class="row g-4 justify-content-center">
        <?php foreach ($categories as $category): 
            $imagePath = $category->image && file_exists(FCPATH . 'uploads/categories/' . $category->image)
                ? base_url('uploads/categories/' . $category->image)
                : 'https://cdn-icons-png.flaticon.com/512/616/616408.png'; 
        ?>
        <div class="col-6 col-md-3 col-lg-2">
            <div class="card card-category text-center p-3 h-100">
                <img src="<?= $imagePath ?>" class="mx-auto mb-3" alt="<?= esc($category->name) ?>" style="height:100px;object-fit:contain;">
                <h6 class="fw-semibold text-dark"><?= esc($category->name) ?></h6>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- ================= MENGAPA PILIH KAMI ================= -->
<div class="py-5 bg-light">
    <div class="container text-center">
        <h2 class="mb-4 section-title">Mengapa Memilih Temari?</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <i class="bi bi-droplet-half fs-1 text-warning"></i>
                <h5 class="fw-bold mt-3">Gula Cair Alami</h5>
                <p>Temari berasal dari tebu murni tanpa bahan kimia tambahan — memberikan rasa manis alami yang sehat.</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="bi bi-gear fs-1 text-warning"></i>
                <h5 class="fw-bold mt-3">Produksi Sendiri</h5>
                <p>Dikelola dengan alat produksi kami sendiri untuk menjaga kualitas dan higienitas setiap tetesnya.</p>
            </div>
            <div class="col-md-4 mb-4">
                <i class="bi bi-tree fs-1 text-warning"></i>
                <h5 class="fw-bold mt-3">Dari Lahan Sendiri</h5>
                <p>Tebu dipanen langsung dari lahan milik kami untuk memastikan kesegaran bahan baku setiap waktu.</p>
            </div>
        </div>
    </div>
</div>

<!-- ================= TESTIMONIAL ================= -->
<div class="container my-5">
    <h2 class="text-center mb-5 section-title">Apa Kata Mereka?</h2>
    <div class="row g-4 justify-content-center">
        <?php foreach ($testimonials as $item): 
            $avatar = $item->image && file_exists(FCPATH . 'uploads/testimonials/' . $item->image)
                ? base_url('uploads/testimonials/' . $item->image)
                : 'https://ui-avatars.com/api/?background=C68642&color=fff&name=' . urlencode($item->customer_name);
        ?>
        <div class="col-md-4">
            <div class="testimonial-card p-4 h-100 text-center">
                <img src="<?= $avatar ?>" class="rounded-circle mb-3" width="80" height="80" style="object-fit:cover;">
                <p class="fst-italic text-secondary">“<?= esc($item->body) ?>”</p>
                <h6 class="fw-bold mt-3 text-dark">- <?= esc($item->customer_name) ?></h6>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?= $this->endSection() ?>
