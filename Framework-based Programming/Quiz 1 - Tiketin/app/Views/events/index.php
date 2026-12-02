<div class="mb-4"><p class="eyebrow mb-1">DISCOVER</p><h1 class="h2 fw-bold">Jelajahi Acara</h1></div>
<form class="row g-2 mb-4" method="get">
  <div class="col-md-8"><input class="form-control form-control-lg" name="q" value="<?= esc(service('request')->getGet('q') ?? '') ?>" placeholder="Cari nama acara atau lokasi..."></div>
  <div class="col-md-4"><button class="btn btn-primary btn-lg w-100">Cari Acara</button></div>
</form>
<div class="row g-4">
<?php foreach ($events as $event): ?>
<div class="col-md-6 col-lg-4"><div class="card event-card h-100 border-0 shadow-sm"><div class="event-placeholder"><i class="bi bi-calendar-event"></i></div><div class="card-body"><p class="small text-primary fw-semibold mb-2"><?= esc(date('d M Y', strtotime($event['event_date']))) ?></p><h2 class="h5 fw-bold"><?= esc($event['event_name']) ?></h2><p class="text-secondary small"><?= esc($event['venue']) ?> · <?= esc($event['address']) ?></p><a class="btn btn-outline-primary w-100" href="/events/<?= esc($event['slug']) ?>">Detail Acara</a></div></div></div>
<?php endforeach; ?>
<?php if (empty($events)): ?><p class="text-secondary">Acara tidak ditemukan.</p><?php endif; ?>
</div>
