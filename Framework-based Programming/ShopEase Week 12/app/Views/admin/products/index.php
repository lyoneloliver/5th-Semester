<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Produk | ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
    <?= $this->include('admin/_navigation') ?>
    <main class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h2 mb-1">Kelola Produk</h1>
                <p class="text-secondary mb-0">Tambah dan ubah produk toko. Menonaktifkan produk tidak menghapus datanya.</p>
            </div>
            <a class="btn btn-success" href="<?= site_url('admin/products/new') ?>">Tambah produk</a>
        </div>

        <?= $this->include('admin/_alerts') ?>

        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Unggulan</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($products === []): ?>
                        <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada produk.</td></tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($product['name']) ?></td>
                                <td><?= esc($product['category_name'] ?? 'Tanpa kategori') ?></td>
                                <td>Rp<?= number_format((float) $product['price'], 0, ',', '.') ?></td>
                                <td><?= esc($product['stock']) ?></td>
                                <td>
                                    <span class="badge <?= $product['status'] === 'active' ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                        <?= $product['status'] === 'active' ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                                <td><?= (int) ($product['is_featured'] ?? 0) === 1 ? 'Ya' : 'Tidak' ?></td>
                                <td>
                                    <div class="d-flex justify-content-end flex-wrap gap-2">
                                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/products/' . $product['id'] . '/edit') ?>">Ubah</a>
                                        <form method="post" action="<?= site_url('admin/products/' . $product['id'] . '/status') ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="status" value="<?= $product['status'] === 'active' ? 'inactive' : 'active' ?>">
                                            <button class="btn btn-sm btn-outline-secondary" type="submit">
                                                <?= $product['status'] === 'active' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
