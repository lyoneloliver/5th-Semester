<?php
$isEditing = $product !== null;
$formAction = $isEditing
    ? site_url('admin/products/' . $product['id'])
    : site_url('admin/products');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEditing ? 'Ubah Produk' : 'Tambah Produk' ?> | ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
    <?= $this->include('admin/_navigation') ?>
    <main class="container py-4" style="max-width: 860px">
        <div class="mb-4">
            <a href="<?= site_url('admin/products') ?>" class="text-decoration-none">← Kembali ke produk</a>
            <h1 class="h2 mt-3 mb-1"><?= $isEditing ? 'Ubah Produk' : 'Tambah Produk' ?></h1>
            <p class="text-secondary mb-0">Produk aktif ditampilkan di katalog jika kategorinya juga aktif.</p>
        </div>

        <?= $this->include('admin/_alerts') ?>

        <form action="<?= $formAction ?>" method="post" enctype="multipart/form-data" class="card border-0 shadow-sm">
            <?= csrf_field() ?>
            <div class="card-body p-3 p-md-4">
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="name" class="form-label">Nama produk</label>
                        <input id="name" name="name" class="form-control" maxlength="150" value="<?= esc(old('name', $product['name'] ?? '')) ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select id="category_id" name="category_id" class="form-select">
                            <option value="">Tanpa kategori</option>
                            <?php foreach ($categories as $category): ?>
                                <?php $selectedCategory = old('category_id', $product['category_id'] ?? ''); ?>
                                <option value="<?= esc($category['id']) ?>" <?= (string) $selectedCategory === (string) $category['id'] ? 'selected' : '' ?>>
                                    <?= esc($category['name']) ?><?= (int) $category['is_active'] === 1 ? '' : ' (nonaktif)' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="price" class="form-label">Harga (Rp)</label>
                        <input id="price" name="price" type="number" class="form-control" min="0" max="9999999999.99" step="0.01" value="<?= esc(old('price', $product['price'] ?? '')) ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="stock" class="form-label">Stok</label>
                        <input id="stock" name="stock" type="number" class="form-control" min="0" step="1" value="<?= esc(old('stock', $product['stock'] ?? '0')) ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Status produk</label>
                        <?php $selectedStatus = old('status', $product['status'] ?? 'active'); ?>
                        <select id="status" name="status" class="form-select" required>
                            <option value="active" <?= $selectedStatus === 'active' ? 'selected' : '' ?>>Aktif</option>
                            <option value="inactive" <?= $selectedStatus === 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea id="description" name="description" class="form-control" rows="4" maxlength="16000"><?= esc(old('description', $product['description'] ?? '')) ?></textarea>
                    </div>
                    <div class="col-md-8">
                        <label for="image" class="form-label">Gambar produk</label>
                        <input id="image" name="image" type="file" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <div class="form-text">JPG, PNG, atau WebP; maksimal 2 MB. Kosongkan jika tidak ingin mengganti gambar.</div>
                        <?php if (!empty($product['image'])): ?>
                            <img class="img-thumbnail mt-2" src="<?= base_url('uploads/products/' . $product['image']) ?>" alt="Gambar <?= esc($product['name']) ?>" style="max-height: 120px">
                        <?php endif; ?>
                    </div>
                    <div class="col-md-4 d-flex align-items-center">
                        <?php $isFeatured = old('is_featured', $product['is_featured'] ?? 0); ?>
                        <input type="hidden" name="is_featured" value="0">
                        <div class="form-check mt-3">
                            <input id="is_featured" name="is_featured" type="checkbox" class="form-check-input" value="1" <?= (string) $isFeatured === '1' ? 'checked' : '' ?>>
                            <label for="is_featured" class="form-check-label">Tandai sebagai produk unggulan</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end gap-2 p-3">
                <a class="btn btn-outline-secondary" href="<?= site_url('admin/products') ?>">Batal</a>
                <button class="btn btn-success" type="submit">Simpan produk</button>
            </div>
        </form>
    </main>
</body>
</html>
