<div class="row g-4">
  <div class="col-lg-8">
    <div class="event-cover rounded-4 mb-4"><i class="bi bi-ticket-perforated"></i></div>
    <p class="eyebrow">DETAIL ACARA</p><h1 class="display-6 fw-bold"><?= esc($event['event_name']) ?></h1>
    <p class="text-secondary"><i class="bi bi-calendar3"></i> <?= esc(date('d F Y', strtotime($event['event_date']))) ?> &nbsp; <i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?></p>
    <hr><p><?= nl2br(esc($event['description'] ?? 'Informasi acara belum tersedia.')) ?></p>
    <h2 class="h5 fw-bold mt-4">Lokasi</h2><p><?= esc($event['venue']) ?>, <?= esc($event['address']) ?></p>
  </div>
  <div class="col-lg-4">
    <div class="card border-0 shadow-sm sticky-lg-top" style="top:20px"><div class="card-body p-4">
      <h2 class="h5 fw-bold">Pilih Tiket</h2>
      <?php foreach ($tickets as $ticket): $available = (int)$ticket['quota'] - (int)$ticket['reserved_qty'] - (int)$ticket['sold_qty']; ?>
      <div class="ticket-option py-3 border-bottom">
        <div class="d-flex justify-content-between"><strong><?= esc($ticket['ticket_name']) ?></strong><strong>Rp<?= number_format($ticket['price'], 0, ',', '.') ?></strong></div>
        <small class="text-secondary"><?= $available ?> tiket tersedia</small>
        <?php if (session('user.role') === 'customer' && $available > 0): ?>
        <form method="post" action="/customer/bookings" class="mt-2">
          <?= csrf_field() ?><input type="hidden" name="ticket_category_id" value="<?= $ticket['id'] ?>">
          <div class="input-group"><input class="form-control" type="number" name="quantity" value="1" min="1" max="<?= min($available, $ticket['max_per_order']) ?>"><button class="btn btn-primary">Pesan</button></div>
        </form>
        <?php elseif (! session('user')): ?><a href="/login" class="btn btn-sm btn-outline-primary mt-2">Login untuk pesan</a>
        <?php else: ?><span class="badge text-bg-secondary mt-2">Stok habis</span><?php endif; ?>
      </div>
      <?php endforeach; ?>
      <?php if (empty($tickets)): ?><p class="text-secondary small">Kategori tiket belum tersedia.</p><?php endif; ?>
    </div></div>
  </div>
</div>
