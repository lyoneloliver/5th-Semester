<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'TIKETIN') ?> | TIKETIN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark tiketin-nav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/">TIKETIN<span class="text-warning">.</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="/events">Jelajahi Acara</a></li>
        <?php if (session('user.role') === 'admin'): ?>
          <li class="nav-item"><a class="nav-link" href="/admin/dashboard">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin/events">Kelola Acara</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin/bookings">Booking</a></li>
          <li class="nav-item"><a class="nav-link" href="/admin/check-in">Check-in</a></li>
        <?php elseif (session('user.role') === 'customer'): ?>
          <li class="nav-item"><a class="nav-link" href="/customer/dashboard">Akun Saya</a></li>
          <li class="nav-item"><a class="nav-link" href="/customer/bookings">Pesanan Saya</a></li>
        <?php elseif (session('user.role') === 'officer'): ?>
          <li class="nav-item"><a class="nav-link" href="/officer/check-in">Check-in</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex gap-2 align-items-center">
        <?php if (session('user')): ?>
          <span class="text-white-50 small d-none d-md-inline"><?= esc(session('user.name')) ?></span>
          <form method="post" action="/logout"><?= csrf_field() ?><button class="btn btn-sm btn-outline-light">Keluar</button></form>
        <?php else: ?>
          <a class="btn btn-sm btn-outline-light" href="/login">Masuk</a>
          <a class="btn btn-sm btn-warning" href="/register">Daftar</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif; ?>
<?php if (session()->getFlashdata('errors')): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
