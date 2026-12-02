<?php
$isEditing = $category !== null;
$formAction = $isEditing
    ? site_url('admin/categories/' . $category['id'])
    : site_url('admin/categories');
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEditing ? 'Ubah Kategori' : 'Tambah Kategori' ?> | ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
    <?= $this->include('admin/_navigation') ?>
    <main class="container py-4" style="max-width: 760px">
        <div class="mb-4">
            <a href="<?= site_url('admin/categories') ?>" class="text-decoration-none">← Kembali ke kategori</a>
            <h1 class="h2 mt-3"><?= $isEditing ? 'Ubah Kategori' : 'Tambah Kategori' ?></h1>
        </div>

        <?= $this->include('admin/_alerts') ?>

        <form action="<?= $formAction ?>" method="post" class="card border-0 shadow-sm">
            <?= csrf_field() ?>
            <div class="card-body p-3 p-md-4">
                <div class="mb-3">
                    <label for="name" class="form-label">Nama kategori</label>
                    <input id="name" name="name" class="form-control" maxlength="100" value="<?= esc(old('name', $category['name'] ?? '')) ?>" required>
                    <div class="form-text">Slug dibuat otomatis dari nama dan dibuat unik.</div>
                </div>
                <div>
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea id="description" name="description" class="form-control" rows="4" maxlength="16000"><?= esc(old('description', $category['description'] ?? '')) ?></textarea>
                </div>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end gap-2 p-3">
                <a class="btn btn-outline-secondary" href="<?= site_url('admin/categories') ?>">Batal</a>
                <button class="btn btn-success" type="submit">Simpan kategori</button>
            </div>
        </form>
    </main>
</body>
</html>
