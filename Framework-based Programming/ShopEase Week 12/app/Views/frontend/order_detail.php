<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pesanan <?= esc($order['order_number']) ?> - ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-4 py-md-5" style="max-width:950px">
    <a href="<?= site_url('pesanan') ?>" class="link-success">← Riwayat pesanan</a>
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mt-2 mb-4">
        <div><h1 class="h2 mb-1">Pesanan <?= esc($order['order_number']) ?></h1><p class="text-muted mb-0"><?= esc($order['created_at']) ?></p></div>
        <span class="badge text-bg-success fs-6"><?= esc(shopease_order_status($order['order_status'])) ?></span>
    </div>
    <?php if ($message = session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc($message) ?></div><?php endif; ?>
    <?php if ($message = session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc($message) ?></div><?php endif; ?>

    <div class="row g-3">
        <section class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h2 class="h5">Produk</h2>
                    <?php foreach ($items as $item): ?>
                        <div class="d-flex justify-content-between gap-3 border-bottom py-2">
                            <span><?= esc($item['product_name']) ?> × <?= esc($item['quantity']) ?></span>
                            <strong>Rp<?= number_format((float) $item['line_total'], 0, ',', '.') ?></strong>
                        </div>
                    <?php endforeach; ?>
                    <div class="d-flex justify-content-between mt-3"><span>Subtotal</span><span>Rp<?= number_format((float) $order['subtotal'], 0, ',', '.') ?></span></div>
                    <div class="d-flex justify-content-between"><span>Ongkos kirim</span><span>Rp<?= number_format((float) $order['shipping_fee'], 0, ',', '.') ?></span></div>
                    <div class="d-flex justify-content-between border-top mt-2 pt-2 fs-5"><strong>Total</strong><strong>Rp<?= number_format((float) $order['total'], 0, ',', '.') ?></strong></div>
                </div>
            </div>
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h2 class="h5">Alamat pengiriman</h2>
                    <strong><?= esc($order['recipient_name']) ?></strong> · <?= esc($order['phone']) ?><br>
                    <?= nl2br(esc($order['address_line'])) ?><br>
                    <?= esc($order['district']) ?>, <?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?>
                    <?php if ($order['tracking_number']): ?><p class="mt-3 mb-0"><strong>Nomor resi:</strong> <?= esc($order['tracking_number']) ?></p><?php endif; ?>
                </div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5">Riwayat status</h2>
                    <ol class="mb-0">
                        <?php foreach ($history as $event): ?>
                            <li class="mb-2">
                                <strong><?= esc(shopease_order_status($event['to_status'])) ?></strong>
                                <span class="text-muted">— <?= esc($event['created_at']) ?></span>
                                <div><?= esc($event['note'] ?? '') ?><?php if ($event['actor_name']): ?> <span class="text-muted">(<?= esc($event['actor_name']) ?>)</span><?php endif; ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </div>
        </section>

        <aside class="col-12 col-lg-5">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h2 class="h5">Pembayaran manual</h2>
                    <p class="mb-1">Status: <strong><?= esc(shopease_payment_status($order['payment_status'])) ?></strong></p>
                    <p class="mb-2">Transfer sebesar <strong>Rp<?= number_format((float) $order['total'], 0, ',', '.') ?></strong> ke:</p>
                    <p><?= nl2br(esc($order['bank_accounts_snapshot'])) ?></p>
                    <?php if ($order['payment_instructions_snapshot']): ?>
                        <h3 class="h6">Instruksi</h3>
                        <p><?= nl2br(esc($order['payment_instructions_snapshot'])) ?></p>
                    <?php endif; ?>
                    <?php if ($order['payment_review_note']): ?><div class="alert alert-warning mb-0"><?= esc($order['payment_review_note']) ?></div><?php endif; ?>
                </div>
            </div>

            <?php if ($order['order_status'] === 'awaiting_payment' && in_array($order['payment_status'], ['unpaid', 'rejected'], true)): ?>
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h2 class="h5">Kirim bukti transfer</h2>
                        <form method="post" action="<?= site_url('pesanan/' . $order['id'] . '/pembayaran') ?>" enctype="multipart/form-data">
                            <?= csrf_field() ?>
                            <input type="file" name="payment_proof" class="form-control mb-2" accept="image/jpeg,image/png,image/webp" required>
                            <p class="form-text">JPG, PNG, atau WebP, maksimal 3 MB.</p>
                            <button class="btn btn-success w-100" type="submit">Unggah bukti pembayaran</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($order['order_status'] === 'awaiting_payment'): ?>
                <form method="post" action="<?= site_url('pesanan/' . $order['id'] . '/batal') ?>" onsubmit="return confirm('Batalkan pesanan ini?')">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-danger w-100" type="submit">Batalkan pesanan</button>
                </form>
            <?php endif; ?>
        </aside>
    </div>
</main>
</body>
</html>
