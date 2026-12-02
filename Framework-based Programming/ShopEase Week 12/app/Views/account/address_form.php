<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= esc($title) ?> - ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-4 py-md-5" style="max-width:850px">
    <a href="<?= site_url('akun/alamat') ?>" class="link-success">← Buku alamat</a>
    <div class="card border-0 shadow-sm mt-3">
        <div class="card-body p-4">
            <h1 class="h2 mb-4"><?= esc($title) ?></h1>
            <?php if ($errors = session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>
            <?php if ($message = session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc($message) ?></div><?php endif; ?>

            <form method="post" action="<?= esc($action) ?>">
                <?= csrf_field() ?>
                <div class="row g-3">
                    <?php
                    $fields = [
                        'label' => ['Label alamat (contoh: Rumah)', 'text', false, 50],
                        'recipient_name' => ['Nama penerima', 'text', true, 100],
                        'phone' => ['Nomor telepon', 'tel', true, 30],
                        'address_line' => ['Alamat lengkap', 'textarea', true, 5000],
                        'district' => ['Kecamatan', 'text', true, 100],
                        'city' => ['Kota/Kabupaten', 'text', true, 100],
                        'province' => ['Provinsi', 'text', true, 100],
                        'postal_code' => ['Kode pos', 'text', true, 10],
                    ];
                    foreach ($fields as $name => [$label, $type, $required, $maxLength]):
                        $value = old($name, $address[$name] ?? '');
                    ?>
                        <div class="<?= $name === 'address_line' ? 'col-12' : 'col-12 col-md-6' ?>">
                            <label for="<?= esc($name) ?>" class="form-label"><?= esc($label) ?><?= $required ? ' *' : '' ?></label>
                            <?php if ($type === 'textarea'): ?>
                                <textarea id="<?= esc($name) ?>" name="<?= esc($name) ?>" class="form-control" rows="3" maxlength="<?= $maxLength ?>" <?= $required ? 'required' : '' ?>><?= esc($value) ?></textarea>
                            <?php else: ?>
                                <input id="<?= esc($name) ?>" type="<?= esc($type) ?>" name="<?= esc($name) ?>" class="form-control" value="<?= esc($value) ?>" maxlength="<?= $maxLength ?>" <?= $required ? 'required' : '' ?>>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                    <?php $primary = old('is_primary', $address['is_primary'] ?? 0); ?>
                    <div class="col-12">
                        <div class="form-check">
                            <input id="is_primary" type="checkbox" class="form-check-input" name="is_primary" value="1" <?= (string) $primary === '1' ? 'checked' : '' ?>>
                            <label for="is_primary" class="form-check-label">Jadikan alamat utama</label>
                        </div>
                        <p class="form-text">Alamat utama otomatis dipilih saat checkout.</p>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button class="btn btn-success" type="submit">Simpan alamat</button>
                        <a href="<?= site_url('akun/alamat') ?>" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
</body>
</html>
