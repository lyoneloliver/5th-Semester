<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Semua Pesanan | ShopEase</title><link href="<?= base_url('assets/bootstrap/bootstrap.min.css') ?>" rel="stylesheet"></head>
<body class="bg-light">
<?= $this->include('admin/_navigation') ?>
<main class="container py-4">
    <h1 class="h2 mb-1">Semua Pesanan</h1>
    <p class="text-muted mb-4">Kelola pembayaran dan pembatalan pesanan pelanggan.</p>
    <?php foreach (['success' => 'success', 'error' => 'danger'] as $key => $type): ?>
        <?php if ($message = session()->getFlashdata($key)): ?><div class="alert alert-<?= $type ?>"><?= esc($message) ?></div><?php endif; ?>
    <?php endforeach; ?>
    <?php if ($orders === []): ?>
        <div class="alert alert-light">Belum ada pesanan.</div>
    <?php else: ?>
        <div class="table-responsive bg-white rounded shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Nomor</th><th>Pelanggan</th><th>Status pesanan</th><th>Pembayaran</th><th>Total</th><th>Dibuat</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= esc($order['order_number']) ?></td>
                        <td><?= esc($order['customer_name']) ?><br><small class="text-muted"><?= esc($order['customer_email']) ?></small></td>
                        <td><?= esc(shopease_order_status($order['order_status'])) ?></td>
                        <td><?= esc(shopease_payment_status($order['payment_status'])) ?></td>
                        <td>Rp<?= number_format((float) $order['total'], 0, ',', '.') ?></td>
                        <td><?= esc($order['created_at']) ?></td>
                        <td><a href="<?= site_url('admin/orders/' . $order['id']) ?>" class="btn btn-sm btn-outline-success">Kelola</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
