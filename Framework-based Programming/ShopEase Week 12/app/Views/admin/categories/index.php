<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Kategori | ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
    <?= $this->include('admin/_navigation') ?>
    <main class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h2 mb-1">Kelola Kategori</h1>
                <p class="text-secondary mb-0">Kategori nonaktif menyembunyikan produknya dari toko tanpa mengubah status produk.</p>
            </div>
            <a class="btn btn-success" href="<?= site_url('admin/categories/new') ?>">Tambah kategori</a>
        </div>

        <?= $this->include('admin/_alerts') ?>

        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Nama</th><th>Slug</th><th>Deskripsi</th><th>Status</th><th class="text-end">Aksi</th></tr>
                    </thead>
                    <tbody>
                    <?php if ($categories === []): ?>
                        <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada kategori.</td></tr>
                    <?php else: ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($category['name']) ?></td>
                                <td><code><?= esc($category['slug']) ?></code></td>
                                <td><?= esc($category['description'] ?? '') ?></td>
                                <td>
                                    <span class="badge <?= (int) $category['is_active'] === 1 ? 'text-bg-success' : 'text-bg-secondary' ?>">
                                        <?= (int) $category['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end flex-wrap gap-2">
                                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/categories/' . $category['id'] . '/edit') ?>">Ubah</a>
                                        <form method="post" action="<?= site_url('admin/categories/' . $category['id'] . '/status') ?>">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="is_active" value="<?= (int) $category['is_active'] === 1 ? '0' : '1' ?>">
                                            <button class="btn btn-sm btn-outline-secondary" type="submit">
                                                <?= (int) $category['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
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
