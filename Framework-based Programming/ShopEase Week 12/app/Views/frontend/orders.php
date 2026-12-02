<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Pesanan Saya - ShopEase</title>
    <link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-4 py-md-5">
    <a href="<?= site_url('/') ?>" class="link-success">← Toko</a>
    <h1 class="h2 mt-2 mb-4">Riwayat Pesanan</h1>
    <?php if ($message = session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc($message) ?></div><?php endif; ?>
    <?php if ($message = session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc($message) ?></div><?php endif; ?>

    <?php if ($orders === []): ?>
        <div class="card border-0 shadow-sm"><div class="card-body p-4">
            <h2 class="h5">Belum ada pesanan</h2>
            <p class="text-muted">Pesanan yang dibuat akan muncul di sini.</p>
            <a href="<?= site_url('products') ?>" class="btn btn-success">Lihat katalog</a>
        </div></div>
    <?php else: ?>
        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Nomor pesanan</th><th>Tanggal</th><th>Status</th><th>Total</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= esc($order['order_number']) ?></td>
                        <td><?= esc($order['created_at']) ?></td>
                        <td><?= esc(shopease_order_status($order['order_status'])) ?></td>
                        <td>Rp<?= number_format((float) $order['total'], 0, ',', '.') ?></td>
                        <td><a href="<?= site_url('pesanan/' . $order['id']) ?>" class="btn btn-sm btn-outline-success">Lihat detail</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
