<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?= csrf_meta() ?>
  <title>Temari - Admin Panel</title>

  <link rel="shortcut icon" href="<?= base_url('logo.png') ?>" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    body {
      background-color: #f8fafc;
      font-family: "Inter", sans-serif;
      overflow-x: hidden;
    }

    /* === TOPBAR === */
    .topbar {
      background-color: #fff;
      border-bottom: 1px solid #e9ecef;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
      position: sticky;
      top: 0;
      z-index: 1040;
    }

    .topbar .navbar-brand {
      font-weight: 700;
      color: #0d6efd !important;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .topbar img {
      height: 30px;
    }

    .topbar .btn-outline-dark {
      border-color: #0d6efd;
      color: #0d6efd;
    }

    .topbar .btn-outline-dark:hover {
      background-color: #0d6efd;
      color: #fff;
    }

    /* === SIDEBAR === */
    .sidebar {
      width: 260px;
      min-height: 100vh;
      background-color: #ffffff;
      border-right: 1px solid #dee2e6;
      transition: all 0.3s ease;
      box-shadow: 2px 0 8px rgba(0, 0, 0, 0.03);
    }

    .sidebar .nav-link {
      color: #495057;
      font-weight: 500;
      border-radius: 8px;
      padding: 10px 14px;
      margin: 3px 0;
      transition: all 0.2s ease;
      display: flex;
      align-items: center;
    }

    .sidebar .nav-link i {
      font-size: 1rem;
      margin-right: 10px;
    }

    .sidebar .nav-link:hover {
      background-color: #e9f2ff;
      color: #0d6efd;
    }

    .sidebar .nav-link.active {
      background-color: #0d6efd;
      color: #fff !important;
    }

    .sidebar hr {
      border-color: #dee2e6;
    }

    .sidebar .dropdown-toggle::after {
      color: #6c757d;
    }

    /* === RESPONSIVE === */
    @media (max-width: 992px) {
      .sidebar {
        position: fixed;
        top: 0;
        left: -260px;
        z-index: 1050;
        height: 100%;
      }

      .sidebar.show {
        left: 0;
      }

      .content {
        padding-top: 70px;
      }
    }

    /* === CONTENT === */
    .content {
      background-color: #f8fafc;
      min-height: 100vh;
    }

    /* === FOOTER DROPDOWN === */
    .dropdown-menu-dark {
      background-color: #ffffff;
      border: 1px solid #dee2e6;
      color: #212529;
    }

    .dropdown-menu-dark .dropdown-item:hover {
      background-color: #f1f3f5;
      color: #0d6efd;
    }
  </style>
</head>
<body>

  <!-- === TOPBAR === -->
  <nav class="navbar navbar-expand-lg topbar px-3">
    <div class="container-fluid">
      <button class="btn btn-outline-dark d-lg-none me-2" id="toggleSidebar">
        <i class="bi bi-list"></i>
      </button>

      <a class="navbar-brand" href="<?= base_url('/') ?>">
        <img src="<?= base_url('logo.png') ?>" alt="Temari Logo">
        Temari
      </a>

      <div class="ms-auto d-flex align-items-center">
        <span class="me-3 text-secondary small">
          <?= esc(session()->get('name')) ?? 'Admin' ?>
        </span>
        <a href="<?= site_url('logout') ?>" class="btn btn-sm btn-outline-danger">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </div>
    </div>
  </nav>

  <div class="d-flex">
    <!-- === SIDEBAR === -->
    <div class="sidebar p-3 d-flex flex-column" id="sidebar">
      <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
          <a href="<?= site_url('admin') ?>" 
             class="nav-link <?= (uri_string() == 'admin') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
          </a>
        </li>
        <li>
          <a href="<?= site_url('admin/categories') ?>" 
             class="nav-link <?= (strpos(uri_string(), 'admin/categories') !== false) ? 'active' : '' ?>">
            <i class="bi bi-tags"></i> Kategori
          </a>
        </li>
        <li>
          <a href="<?= site_url('admin/products') ?>" 
             class="nav-link <?= (strpos(uri_string(), 'admin/products') !== false) ? 'active' : '' ?>">
            <i class="bi bi-box-seam"></i> Produk
          </a>
        </li>
        <li>
          <a href="<?= site_url('admin/testimonials') ?>" 
             class="nav-link <?= (strpos(uri_string(), 'admin/testimonials') !== false) ? 'active' : '' ?>">
            <i class="bi bi-chat-left-quote"></i> Testimoni
          </a>
        </li>
        <li>
          <a href="<?= site_url('admin/about') ?>" 
             class="nav-link <?= (strpos(uri_string(), 'admin/about') !== false) ? 'active' : '' ?>">
            <i class="bi bi-blockquote-left"></i> About
          </a>
        </li>
        <li>
          <a href="<?= site_url('admin/users') ?>" 
             class="nav-link <?= (strpos(uri_string(), 'admin/users') !== false) ? 'active' : '' ?>">
            <i class="bi bi-people-fill"></i> Users
          </a>
        </li>
        <li>
          <a href="<?= site_url('admin/settings') ?>" 
             class="nav-link <?= (strpos(uri_string(), 'admin/settings') !== false) ? 'active' : '' ?>">
            <i class="bi bi-gear"></i> Pengaturan
          </a>
        </li>
      </ul>

      <hr>
      <div class="dropdown mt-auto">
        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
          <strong><?= esc(session()->get('name')) ?? 'Admin' ?></strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
          <li>
            <a class="dropdown-item" href="<?= site_url('logout') ?>">
              <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
          </li>
        </ul>
      </div>
    </div>

    <!-- === CONTENT === -->
    <div class="flex-grow-1 p-4 content">
      <?= $this->renderSection('content') ?>
    </div>
  </div>

  <!-- === SCRIPT === -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const toggleSidebar = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');

    toggleSidebar.addEventListener('click', () => {
      sidebar.classList.toggle('show');
    });
  </script>

  <?= $this->renderSection('scripts') ?>
</body>
</html>
