<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= esc($product['name']) ?> - ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-4 py-md-5">
    <a href="<?= site_url('products') ?>" class="link-success">← Kembali ke katalog</a>
    <div class="row g-4 mt-2">
        <div class="col-md-6">
            <?php if ($product['image']): ?>
                <img class="img-fluid rounded shadow-sm" src="<?= base_url('uploads/products/' . esc($product['image'])) ?>" alt="<?= esc($product['name']) ?>">
            <?php else: ?>
                <div class="bg-white rounded d-grid shadow-sm" style="height:350px;place-items:center;font-size:4rem">▧</div>
            <?php endif; ?>
        </div>
        <div class="col-md-6">
            <h1><?= esc($product['name']) ?></h1>
            <h3 class="text-success">Rp<?= number_format((float) $product['price'], 0, ',', '.') ?></h3>
            <p><?= nl2br(esc($product['description'])) ?></p>
            <p class="mb-4">Stok tersedia: <?= esc($product['stock']) ?></p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif; ?>

            <?php if ($isCustomer && (int) $product['stock'] > 0): ?>
                <form method="post" action="<?= site_url('cart/add/' . $product['id']) ?>" class="d-flex flex-wrap gap-2 align-items-end">
                    <?= csrf_field() ?>
                    <label class="form-label mb-0">
                        Jumlah
                        <input type="number" name="quantity" class="form-control mt-1" value="1" min="1" max="<?= min(99, (int) $product['stock']) ?>" required>
                    </label>
                    <button class="btn btn-success" type="submit">Tambah ke keranjang</button>
                    <a href="<?= site_url('cart') ?>" class="btn btn-outline-success">Lihat keranjang</a>
                </form>
            <?php elseif (!$isCustomer): ?>
                <p class="text-muted">Masuk sebagai pelanggan untuk menambahkan produk ke keranjang.</p>
                <a href="<?= site_url('masuk') ?>" class="btn btn-success">Masuk</a>
            <?php else: ?>
                <p class="text-danger">Stok sedang habis.</p>
            <?php endif; ?>
        </div>
    </div>
</main>
</body>
</html>
