<section class="hero rounded-4 p-4 p-md-5 mb-5 text-white">
  <div class="row align-items-center">
    <div class="col-lg-8">
      <span class="badge bg-warning text-dark mb-3">EVENTS MADE EASY</span>
      <h1 class="display-5 fw-bold">Temukan acara.<br>Pesan tiket dengan mudah.</h1>
      <p class="lead text-white-50">Seminar, konser, festival, dan pengalaman menarik ada di satu tempat.</p>
      <a href="/events" class="btn btn-warning btn-lg mt-2">Jelajahi Acara <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="col-lg-4 d-none d-lg-block text-center"><i class="bi bi-ticket-perforated hero-icon"></i></div>
  </div>
</section>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div><p class="eyebrow mb-1">PILIHAN UNTUKMU</p><h2 class="h3 fw-bold">Acara mendatang</h2></div>
  <a href="/events" class="text-decoration-none">Lihat semua <i class="bi bi-arrow-right"></i></a>
</div>
<div class="row g-4">
<?php foreach ($events as $event): ?>
  <div class="col-md-6 col-lg-4">
    <div class="card event-card h-100 border-0 shadow-sm">
      <div class="event-placeholder"><i class="bi bi-calendar-event"></i></div>
      <div class="card-body">
        <span class="badge text-bg-light mb-2"><?= esc(date('d M Y', strtotime($event['event_date']))) ?></span>
        <h3 class="h5 fw-bold"><?= esc($event['event_name']) ?></h3>
        <p class="text-secondary small"><i class="bi bi-geo-alt"></i> <?= esc($event['venue']) ?></p>
        <a href="/events/<?= esc($event['slug']) ?>" class="btn btn-outline-primary w-100">Lihat Detail</a>
      </div>
    </div>
  </div>
<?php endforeach; ?>
<?php if (empty($events)): ?><p class="text-secondary">Belum ada acara yang dipublikasikan.</p><?php endif; ?>
</div>
