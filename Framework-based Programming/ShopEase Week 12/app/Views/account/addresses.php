<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Buku Alamat - ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <a href="<?= site_url('/') ?>" class="link-success">← Toko</a>
            <h1 class="h2 mt-2 mb-1">Buku Alamat</h1>
            <p class="text-muted mb-0">Simpan alamat pengiriman dan pilih alamat utama untuk checkout.</p>
        </div>
        <a href="<?= site_url('akun/alamat/baru') ?>" class="btn btn-success">Tambah alamat</a>
    </div>

    <?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $type): ?>
        <?php if ($message = session()->getFlashdata($key)): ?>
            <div class="alert alert-<?= $type ?>"><?= esc($message) ?></div>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if ($addresses === []): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5">Belum ada alamat</h2>
                <p class="text-muted">Tambahkan alamat agar dapat dipilih saat checkout.</p>
                <a href="<?= site_url('akun/alamat/baru') ?>" class="btn btn-success">Tambah alamat pertama</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($addresses as $address): ?>
                <div class="col-12 col-lg-6">
                    <article class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between gap-2">
                                <div>
                                    <h2 class="h5 mb-1"><?= esc($address['recipient_name']) ?></h2>
                                    <?php if ($address['label']): ?><p class="text-muted mb-2"><?= esc($address['label']) ?></p><?php endif; ?>
                                </div>
                                <?php if ($address['is_primary']): ?><span class="badge text-bg-success align-self-start">Alamat utama</span><?php endif; ?>
                            </div>
                            <p class="mb-1"><?= esc($address['phone']) ?></p>
                            <p class="mb-3"><?= nl2br(esc($address['address_line'])) ?><br>
                                <?= esc($address['district']) ?>, <?= esc($address['city']) ?><br>
                                <?= esc($address['province']) ?> <?= esc($address['postal_code']) ?>
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="<?= site_url('akun/alamat/' . $address['id'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary">Ubah</a>
                                <?php if (!$address['is_primary']): ?>
                                    <form method="post" action="<?= site_url('akun/alamat/' . $address['id'] . '/utama') ?>">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-outline-success" type="submit">Jadikan utama</button>
                                    </form>
                                <?php endif; ?>
                                <form method="post" action="<?= site_url('akun/alamat/' . $address['id'] . '/hapus') ?>" onsubmit="return confirm('Hapus alamat ini?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
