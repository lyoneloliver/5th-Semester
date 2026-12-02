<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Checkout - ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-4 py-md-5" style="max-width:1000px">
    <a href="<?= site_url('cart') ?>" class="link-success">← Kembali ke keranjang</a>
    <h1 class="h2 mt-2 mb-4">Checkout</h1>
    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <?php if ($message = session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc($message) ?></div><?php endif; ?>

    <form method="post" action="<?= site_url('checkout') ?>">
        <?= csrf_field() ?>
        <div class="row g-4">
            <section class="col-12 col-lg-7">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h2 class="h5 mb-3">Pilih alamat pengiriman</h2>
                        <?php foreach ($addresses as $address): ?>
                            <?php $selectedAddress = old('address_id', (string) ($addresses[0]['id'] ?? '')); ?>
                            <label class="border rounded p-3 mb-2 d-block">
                                <input class="form-check-input me-2" type="radio" name="address_id" value="<?= esc($address['id']) ?>" <?= (string) $address['id'] === (string) $selectedAddress ? 'checked' : '' ?> required>
                                <strong><?= esc($address['recipient_name']) ?></strong>
                                <?php if ($address['is_primary']): ?><span class="badge text-bg-success ms-1">Utama</span><?php endif; ?>
                                <div class="small text-muted mt-1">
                                    <?= esc($address['phone']) ?><br>
                                    <?= nl2br(esc($address['address_line'])) ?><br>
                                    <?= esc($address['district']) ?>, <?= esc($address['city']) ?>, <?= esc($address['province']) ?> <?= esc($address['postal_code']) ?>
                                </div>
                            </label>
                        <?php endforeach; ?>
                        <a href="<?= site_url('akun/alamat') ?>" class="btn btn-sm btn-outline-success mt-2">Kelola buku alamat</a>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h2 class="h5">Catatan untuk toko <span class="text-muted fw-normal">(opsional)</span></h2>
                        <textarea name="customer_note" class="form-control" rows="3" maxlength="5000"><?= esc(old('customer_note', '')) ?></textarea>
                    </div>
                </div>
            </section>

            <aside class="col-12 col-lg-5">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h2 class="h5">Ringkasan pesanan</h2>
                        <?php foreach ($items as $item): ?>
                            <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                                <span><?= esc($item['name']) ?> × <?= esc($item['quantity']) ?></span>
                                <strong>Rp<?= number_format((float) $item['price_at_add'] * (int) $item['quantity'], 0, ',', '.') ?></strong>
                            </div>
                        <?php endforeach; ?>
                        <div class="d-flex justify-content-between mt-3"><span>Subtotal</span><span>Rp<?= number_format((float) $summary['subtotal'], 0, ',', '.') ?></span></div>
                        <div class="d-flex justify-content-between"><span>Ongkos kirim</span><span>Rp<?= number_format((float) $summary['shipping_fee'], 0, ',', '.') ?></span></div>
                        <div class="d-flex justify-content-between border-top mt-2 pt-2 fs-5"><strong>Total</strong><strong>Rp<?= number_format((float) $summary['total'], 0, ',', '.') ?></strong></div>
                    </div>
                </div>
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h2 class="h5">Pembayaran manual</h2>
                        <h3 class="h6">Rekening tujuan</h3>
                        <p><?= nl2br(esc($settings['bank_accounts'])) ?></p>
                        <?php if ($settings['payment_instructions']): ?>
                            <h3 class="h6">Instruksi pembayaran</h3>
                            <p class="mb-0"><?= nl2br(esc($settings['payment_instructions'])) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <button class="btn btn-success btn-lg w-100" type="submit">Buat pesanan</button>
                <p class="form-text mt-2">Pesanan akan menahan stok dan berstatus menunggu pembayaran.</p>
            </aside>
        </div>
    </form>
</main>
</body>
</html>
