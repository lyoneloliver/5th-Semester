<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container py-2">
        <a class="navbar-brand fw-bold" href="<?= site_url('admin') ?>">
            <span class="badge text-bg-success me-1">S</span>Panel Admin Toko ShopEase
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavigation" aria-controls="adminNavigation" aria-expanded="false" aria-label="Buka menu panel">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavigation">
            <div class="d-flex flex-column flex-lg-row flex-wrap gap-2 ms-lg-auto mt-3 mt-lg-0">
                <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin') ?>">Dashboard</a>
                <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/products') ?>">Produk</a>
                <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/categories') ?>">Kategori</a>
                <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/orders') ?>">Pesanan</a>
                <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/pengaturan') ?>">Pengaturan Toko</a>
                <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('gudang/orders') ?>">Antrean Gudang</a>
                <a class="btn btn-sm btn-outline-success" href="<?= site_url('/') ?>">Lihat Toko</a>
                <form method="post" action="<?= site_url('keluar') ?>" class="m-0">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger w-100" type="submit">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</nav>
<script src="<?= base_url('assets/bootstrap/bootstrap.bundle.min.js') ?>"></script>
