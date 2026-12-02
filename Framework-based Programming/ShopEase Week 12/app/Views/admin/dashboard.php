<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
    <?= $this->include('admin/_navigation') ?>
    <div class="container py-5">
        <h1>Dashboard Admin Toko</h1>
        <p class="text-secondary">Kelola katalog, kategori, dan informasi operasional toko ShopEase dari panel ini.</p>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card p-4">
                    <small>Total produk</small>
                    <h2><?= esc($productCount) ?></h2>
                    <a href="<?= site_url('admin/products') ?>">Kelola produk →</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4">
                    <small>Total pelanggan</small>
                    <h2><?= esc($customerCount) ?></h2>
                    <span class="text-secondary">Akun dengan role customer</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <small>Kategori toko</small>
                    <h2 class="fs-4 mt-2">Kelola visibilitas</h2>
                    <a href="<?= site_url('admin/categories') ?>">Kelola kategori →</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 h-100">
                    <small>Total pesanan</small>
                    <h2><?= esc($orderCount) ?></h2>
                    <a href="<?= site_url('admin/orders') ?>">Kelola pesanan →</a>
                </div>
            </div>
        </div>
        <div class="alert alert-info mt-4 mb-0">
            Panel ini adalah halaman administrasi toko. Katalog publik dapat dilihat melalui tombol <strong>Lihat Toko</strong> di navigasi.
        </div>
    </div>
</body>
</html>
