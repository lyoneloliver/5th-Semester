<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Antrean Gudang - ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-4 py-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div><a href="<?= site_url('/') ?>" class="link-success">← Toko</a><h1 class="h2 mt-2 mb-1">Antrean Gudang</h1>
            <p class="text-muted mb-0">Hanya pesanan dengan pembayaran terverifikasi yang tampil di sini.</p></div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge text-bg-success fs-6"><?= count($orders) ?> pesanan</span>
            <form method="post" action="<?= site_url('keluar') ?>" class="m-0"><?= csrf_field() ?><button class="btn btn-outline-danger btn-sm" type="submit">Keluar</button></form>
        </div>
    </div>
    <?php if ($message = session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc($message) ?></div><?php endif; ?>
    <?php if ($message = session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc($message) ?></div><?php endif; ?>

    <?php if ($orders === []): ?>
        <div class="card border-0 shadow-sm"><div class="card-body p-4">
            <h2 class="h5">Antrean kosong</h2><p class="text-muted mb-0">Pesanan berbayar yang perlu diproses akan muncul di sini.</p>
        </div></div>
    <?php else: ?>
        <div class="d-grid gap-3">
            <?php foreach ($orders as $order): ?>
                <article class="card border-0 shadow-sm"><div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
                        <div><h2 class="h5 mb-1"><?= esc($order['order_number']) ?></h2>
                            <p class="text-muted mb-0"><?= esc($order['customer_name']) ?> · <?= esc($order['customer_email']) ?></p></div>
                        <span class="badge text-bg-success align-self-start"><?= esc(shopease_order_status($order['order_status'])) ?></span>
                    </div>
                    <p class="mb-1"><strong>Penerima:</strong> <?= esc($order['recipient_name']) ?> · <?= esc($order['phone']) ?></p>
                    <p class="mb-3"><?= nl2br(esc($order['address_line'])) ?>, <?= esc($order['district']) ?>, <?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?></p>
                    <?php if ($order['order_status'] === 'processing'): ?>
                        <form method="post" action="<?= site_url('gudang/orders/' . $order['id'] . '/status') ?>" class="row g-2">
                            <?= csrf_field() ?>
                            <div class="col-12 col-md-4"><label class="form-label" for="tracking-<?= esc($order['id']) ?>">Nomor resi</label>
                                <input id="tracking-<?= esc($order['id']) ?>" name="tracking_number" class="form-control" maxlength="100" required></div>
                            <div class="col-12 col-md-5"><label class="form-label" for="note-<?= esc($order['id']) ?>">Catatan (opsional)</label>
                                <input id="note-<?= esc($order['id']) ?>" name="note" class="form-control" maxlength="2000"></div>
                            <div class="col-12 col-md-3 d-flex align-items-end"><button class="btn btn-success w-100" type="submit">Tandai dikirim</button></div>
                        </form>
                    <?php elseif ($order['order_status'] === 'shipped'): ?>
                        <p class="mb-2"><strong>Resi:</strong> <?= esc($order['tracking_number']) ?></p>
                        <form method="post" action="<?= site_url('gudang/orders/' . $order['id'] . '/status') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="tracking_number" value="<?= esc($order['tracking_number']) ?>">
                            <label class="form-label" for="note-<?= esc($order['id']) ?>">Catatan (opsional)</label>
                            <input id="note-<?= esc($order['id']) ?>" name="note" class="form-control mb-2" maxlength="2000">
                            <button class="btn btn-outline-success" type="submit">Tandai selesai</button>
                        </form>
                    <?php else: ?>
                        <p class="mb-0">Pesanan selesai dikirim dengan resi <?= esc($order['tracking_number']) ?>.</p>
                    <?php endif; ?>
                </div></article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
