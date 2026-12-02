<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan Toko | ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <style>
        :root { --green: #176b4b; --ink: #17231f; --muted: #718078; --line: #e9eee9; }
        body { background: #f8faf7; color: var(--ink); }
        .settings-card { border: 1px solid var(--line); border-radius: 18px; }
        .btn-green { background: var(--green); border: 0; color: #fff; font-weight: 700; }
        .btn-green:hover { background: #10543a; color: #fff; }
        .form-label { font-weight: 600; }
        .muted { color: var(--muted); }
    </style>
</head>
<body>
    <?= $this->include('admin/_navigation') ?>

    <main class="container py-4 py-md-5">
        <div class="mb-4">
            <p class="text-uppercase small fw-bold mb-1" style="color: var(--green)">Panel Admin Toko</p>
            <h1 class="h2 fw-bold mb-2">Pengaturan Toko</h1>
            <p class="muted mb-0">Atur ongkos kirim, informasi pembayaran, dan kontak toko.</p>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success" role="status"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?php $errors = session()->getFlashdata('errors') ?? []; ?>
        <?php if ($errors !== []): ?>
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('admin/pengaturan') ?>" method="post">
            <?= csrf_field() ?>
            <section class="card settings-card shadow-sm mb-4">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5 fw-bold mb-1">Pengiriman</h2>
                    <p class="muted small mb-4">Tentukan biaya tetap dan batas minimum untuk gratis ongkir.</p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="shipping_fee" class="form-label">Ongkos kirim tetap (Rp)</label>
                            <input
                                id="shipping_fee"
                                name="shipping_fee"
                                type="number"
                                class="form-control"
                                min="0"
                                max="9999999999.99"
                                step="0.01"
                                value="<?= esc(old('shipping_fee', $settings['shipping_fee'])) ?>"
                                required
                            >
                        </div>
                        <div class="col-md-6">
                            <label for="free_shipping_threshold" class="form-label">Minimum belanja gratis ongkir (Rp)</label>
                            <input
                                id="free_shipping_threshold"
                                name="free_shipping_threshold"
                                type="number"
                                class="form-control"
                                min="0"
                                max="9999999999.99"
                                step="0.01"
                                value="<?= esc(old('free_shipping_threshold', $settings['free_shipping_threshold'])) ?>"
                                required
                            >
                        </div>
                    </div>
                </div>
            </section>

            <section class="card settings-card shadow-sm mb-4">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5 fw-bold mb-1">Pembayaran</h2>
                    <p class="muted small mb-4">Informasi di bawah ini akan membantu pelanggan menyelesaikan pembayaran.</p>
                    <div class="mb-3">
                        <label for="bank_accounts" class="form-label">Informasi rekening bank</label>
                        <textarea
                            id="bank_accounts"
                            name="bank_accounts"
                            class="form-control"
                            rows="4"
                            maxlength="16000"
                            aria-describedby="bank_accounts_help"
                        ><?= esc(old('bank_accounts', $settings['bank_accounts'] ?? '')) ?></textarea>
                        <div id="bank_accounts_help" class="form-text">Masukkan nama bank, nomor rekening, dan nama pemilik rekening.</div>
                    </div>
                    <div>
                        <label for="payment_instructions" class="form-label">Instruksi pembayaran</label>
                        <textarea
                            id="payment_instructions"
                            name="payment_instructions"
                            class="form-control"
                            rows="4"
                            maxlength="16000"
                        ><?= esc(old('payment_instructions', $settings['payment_instructions'] ?? '')) ?></textarea>
                    </div>
                </div>
            </section>

            <section class="card settings-card shadow-sm mb-4">
                <div class="card-body p-3 p-md-4">
                    <h2 class="h5 fw-bold mb-1">Kontak toko</h2>
                    <p class="muted small mb-4">Kontak yang dapat digunakan pelanggan untuk menghubungi toko.</p>
                    <label for="store_contact" class="form-label">Kontak (maksimal 100 karakter)</label>
                    <input
                        id="store_contact"
                        name="store_contact"
                        type="text"
                        class="form-control"
                        maxlength="100"
                        value="<?= esc(old('store_contact', $settings['store_contact'] ?? '')) ?>"
                    >
                </div>
            </section>

            <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                <a class="btn btn-outline-secondary" href="<?= site_url('admin') ?>">Kembali ke dashboard</a>
                <button class="btn btn-green px-4" type="submit">Simpan pengaturan</button>
            </div>
        </form>
    </main>
</body>
</html>
