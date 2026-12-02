<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Keranjang - ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <a href="<?= site_url('products') ?>" class="link-success">← Lanjut belanja</a>
            <h1 class="h2 mt-2 mb-0">Keranjang Belanja</h1>
        </div>
        <a href="<?= site_url('akun/alamat') ?>" class="btn btn-outline-success">Buku alamat</a>
    </div>

    <?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $type): ?>
        <?php if ($message = session()->getFlashdata($key)): ?>
            <div class="alert alert-<?= $type ?>"><?= esc($message) ?></div>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if ($items === []): ?>
        <section class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5">Keranjang masih kosong</h2>
                <p class="text-muted">Pilih produk dari katalog untuk mulai berbelanja.</p>
                <a href="<?= site_url('products') ?>" class="btn btn-success">Buka katalog</a>
            </div>
        </section>
    <?php else: ?>
        <?php if ($hasPriceChanges): ?>
            <div class="alert alert-warning">
                <strong>Ada perubahan harga.</strong> Periksa harga terbaru dan setujui sebelum melanjutkan checkout.
                <form method="post" action="<?= site_url('cart/accept-prices') ?>" class="mt-2">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-sm btn-warning">Setujui harga terbaru</button>
                </form>
            </div>
        <?php endif; ?>
        <?php if ($hasUnavailableProducts): ?>
            <div class="alert alert-danger">Ada produk yang sudah tidak tersedia. Hapus produk tersebut sebelum checkout.</div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="d-grid gap-3">
                    <?php foreach ($items as $item): ?>
                        <article class="card border-0 shadow-sm">
                            <div class="card-body">
                                <div class="d-flex flex-column flex-sm-row justify-content-between gap-3">
                                    <div class="flex-grow-1">
                                        <h2 class="h5 mb-1"><?= esc($item['name'] ?? 'Produk tidak tersedia') ?></h2>
                                        <?php if ($item['available']): ?>
                                            <?php if ($item['price_changed']): ?>
                                                <p class="mb-1">Harga saat ditambahkan: Rp<?= number_format((float) $item['price_at_add'], 0, ',', '.') ?></p>
                                                <p class="text-danger mb-2">Harga sekarang: Rp<?= number_format((float) $item['current_price'], 0, ',', '.') ?></p>
                                            <?php else: ?>
                                                <p class="text-success mb-2">Rp<?= number_format((float) $item['price_at_add'], 0, ',', '.') ?> per item</p>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <p class="text-danger mb-2">Produk tidak aktif, stok tidak cukup, atau kategorinya tidak tersedia.</p>
                                        <?php endif; ?>
                                        <form method="post" action="<?= site_url('cart/' . $item['id'] . '/update') ?>" class="d-flex flex-wrap align-items-end gap-2">
                                            <?= csrf_field() ?>
                                            <label class="form-label mb-0">
                                                Jumlah
                                                <input type="number" name="quantity" class="form-control form-control-sm mt-1" value="<?= esc($item['quantity']) ?>" min="1" max="99" required>
                                            </label>
                                            <button class="btn btn-sm btn-outline-success" type="submit">Perbarui</button>
                                        </form>
                                    </div>
                                    <div class="text-sm-end">
                                        <strong>Subtotal<br>Rp<?= number_format((float) $item['price_at_add'] * (int) $item['quantity'], 0, ',', '.') ?></strong>
                                        <form method="post" action="<?= site_url('cart/' . $item['id'] . '/remove') ?>" class="mt-2">
                                            <?= csrf_field() ?>
                                            <button class="btn btn-sm btn-link text-danger px-0" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
            <aside class="col-12 col-lg-4">
                <section class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h2 class="h5">Ringkasan</h2>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Total barang</span><strong>Rp<?= number_format($subtotal, 0, ',', '.') ?></strong>
                        </div>
                        <?php if ($hasPriceChanges || $hasUnavailableProducts): ?>
                            <button class="btn btn-success w-100" type="button" disabled>Lanjut ke checkout</button>
                            <p class="form-text mt-2 mb-0">Selesaikan pemeriksaan harga dan ketersediaan terlebih dahulu.</p>
                        <?php else: ?>
                            <a class="btn btn-success w-100" href="<?= site_url('checkout') ?>">Lanjut ke checkout</a>
                        <?php endif; ?>
                    </div>
                </section>
            </aside>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
