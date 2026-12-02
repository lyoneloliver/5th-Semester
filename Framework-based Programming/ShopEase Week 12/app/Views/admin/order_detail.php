<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pesanan <?= esc($order['order_number']) ?> | ShopEase</title><link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet"></head>
<body class="bg-light">
<?= $this->include('admin/_navigation') ?>
<main class="container py-4">
<a href="<?= site_url('admin/orders') ?>" class="link-success">← Semua pesanan</a>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mt-2 mb-4">
    <div><h1 class="h2 mb-1">Pesanan <?= esc($order['order_number']) ?></h1><p class="text-muted mb-0">Dibuat <?= esc($order['created_at']) ?></p></div>
    <div><span class="badge text-bg-success"><?= esc(shopease_order_status($order['order_status'])) ?></span>
        <span class="badge text-bg-secondary"><?= esc(shopease_payment_status($order['payment_status'])) ?></span></div>
</div>
<?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $type): ?>
    <?php if ($message = session()->getFlashdata($key)): ?><div class="alert alert-<?= $type ?>"><?= esc($message) ?></div><?php endif; ?>
<?php endforeach; ?>

<div class="row g-3">
    <section class="col-12 col-lg-7">
        <div class="card shadow-sm border-0 mb-3"><div class="card-body">
            <h2 class="h5">Pelanggan dan pengiriman</h2>
            <p><strong><?= esc($customer['name'] ?? 'Pelanggan') ?></strong> · <?= esc($customer['email'] ?? '') ?><br>
                <?= esc($order['recipient_name']) ?> · <?= esc($order['phone']) ?><br>
                <?= nl2br(esc($order['address_line'])) ?><br>
                <?= esc($order['district']) ?>, <?= esc($order['city']) ?>, <?= esc($order['province']) ?> <?= esc($order['postal_code']) ?>
            </p>
            <?php if ($order['customer_note']): ?><p class="mb-0"><strong>Catatan pelanggan:</strong> <?= nl2br(esc($order['customer_note'])) ?></p><?php endif; ?>
        </div></div>
        <div class="card shadow-sm border-0 mb-3"><div class="card-body">
            <h2 class="h5">Rincian produk</h2>
            <?php foreach ($items as $item): ?>
                <div class="d-flex justify-content-between gap-3 border-bottom py-2">
                    <span><?= esc($item['product_name']) ?> × <?= esc($item['quantity']) ?></span>
                    <strong>Rp<?= number_format((float) $item['line_total'], 0, ',', '.') ?></strong>
                </div>
            <?php endforeach; ?>
            <div class="d-flex justify-content-between mt-3"><span>Subtotal</span><span>Rp<?= number_format((float) $order['subtotal'], 0, ',', '.') ?></span></div>
            <div class="d-flex justify-content-between"><span>Ongkos kirim</span><span>Rp<?= number_format((float) $order['shipping_fee'], 0, ',', '.') ?></span></div>
            <div class="d-flex justify-content-between border-top mt-2 pt-2 fs-5"><strong>Total</strong><strong>Rp<?= number_format((float) $order['total'], 0, ',', '.') ?></strong></div>
        </div></div>
        <div class="card shadow-sm border-0"><div class="card-body">
            <h2 class="h5">Riwayat status</h2>
            <ol class="mb-0"><?php foreach ($history as $event): ?>
                <li class="mb-2"><strong><?= esc(shopease_order_status($event['to_status'])) ?></strong>
                    <span class="text-muted">— <?= esc($event['created_at']) ?></span>
                    <div><?= esc($event['note'] ?? '') ?><?php if ($event['actor_name']): ?> <span class="text-muted">(<?= esc($event['actor_name']) ?>)</span><?php endif; ?></div>
                </li>
            <?php endforeach; ?></ol>
        </div></div>
    </section>
    <aside class="col-12 col-lg-5">
        <div class="card shadow-sm border-0 mb-3"><div class="card-body">
            <h2 class="h5">Pembayaran manual</h2>
            <p>Status: <strong><?= esc(shopease_payment_status($order['payment_status'])) ?></strong></p>
            <p>Rekening yang ditampilkan kepada pelanggan:</p>
            <p><?= nl2br(esc($order['bank_accounts_snapshot'])) ?></p>
            <?php if ($order['payment_proof']): ?>
                <a class="btn btn-outline-success mb-3" href="<?= site_url('admin/orders/' . $order['id'] . '/payment-proof') ?>">Unduh bukti pembayaran</a>
            <?php else: ?>
                <p class="text-muted">Belum ada bukti pembayaran.</p>
            <?php endif; ?>
            <?php if ($order['payment_review_note']): ?><div class="alert alert-warning"><?= esc($order['payment_review_note']) ?></div><?php endif; ?>
            <?php if ($order['payment_status'] === 'pending_review' && $order['order_status'] === 'awaiting_payment'): ?>
                <form method="post" action="<?= site_url('admin/orders/' . $order['id'] . '/payment') ?>">
                    <?= csrf_field() ?>
                    <label class="form-label" for="review-note">Catatan tinjauan (opsional)</label>
                    <textarea id="review-note" name="note" class="form-control mb-2" rows="2" maxlength="2000"><?= esc(old('note', '')) ?></textarea>
                    <div class="d-flex gap-2">
                        <button class="btn btn-success flex-fill" name="decision" value="approve" type="submit">Verifikasi pembayaran</button>
                        <button class="btn btn-outline-danger flex-fill" name="decision" value="reject" type="submit">Tolak</button>
                    </div>
                </form>
            <?php endif; ?>
        </div></div>
        <?php if (in_array($order['order_status'], ['awaiting_payment', 'processing'], true)): ?>
            <div class="card shadow-sm border-0"><div class="card-body">
                <h2 class="h5">Batalkan pesanan</h2>
                <p class="text-muted">Stok yang masih dicadangkan akan dikembalikan ke katalog.</p>
                <form method="post" action="<?= site_url('admin/orders/' . $order['id'] . '/cancel') ?>" onsubmit="return confirm('Batalkan pesanan ini?')">
                    <?= csrf_field() ?>
                    <label for="cancel-note" class="form-label">Catatan</label>
                    <input id="cancel-note" name="note" class="form-control mb-2" maxlength="2000">
                    <button class="btn btn-outline-danger w-100" type="submit">Batalkan pesanan</button>
                </form>
            </div></div>
        <?php endif; ?>
    </aside>
</div>
</main>
</body>
</html>
