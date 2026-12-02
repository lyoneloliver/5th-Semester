<div class="auth-wrap mx-auto"><div class="text-center mb-4"><p class="eyebrow">TICKET VALIDATION</p><h1 class="h2 fw-bold">Validasi Tiket</h1><p class="text-secondary">Masukkan kode e-ticket untuk memeriksa dan melakukan check-in.</p></div>
<div class="card border-0 shadow-sm"><div class="card-body p-4">
<?php if (isset($result)): ?><div class="alert alert-<?= str_contains(strtolower($result), 'berhasil')?'success':'warning' ?>"><?= esc($result) ?></div><?php endif; ?>
<form method="post" action="<?= session('user.role')==='officer'?'/officer/check-in':'/admin/check-in' ?>"><?= csrf_field() ?><label class="form-label">Kode Tiket</label><input class="form-control form-control-lg mb-3" name="ticket_code" required placeholder="ETK-..."><button class="btn btn-primary w-100">Validasi & Check-in</button></form>
<?php if ($ticket): ?><hr><h2 class="h5 fw-bold mt-3"><?= esc($ticket['event_name']) ?></h2><p class="mb-1">Kode: <?= esc($ticket['ticket_code']) ?></p><p class="mb-1">Booking: <?= esc($ticket['booking_code']) ?></p><p class="mb-0">Status: <strong><?= esc($ticket['status']) ?></strong></p><?php endif; ?>
</div></div></div>
