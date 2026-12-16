<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <nav class="small mb-3"><a href="<?= base_url('communities') ?>"><i class="bi bi-arrow-left"></i> Semua komunitas</a></nav>
  <section class="card mb-4"><div class="card-body p-4 p-lg-5">
    <div class="d-flex flex-wrap gap-4 justify-content-between align-items-start">
      <div class="d-flex gap-3">
        <span class="rounded-circle bg-primary-subtle text-primary p-3 align-self-start"><i class="bi bi-people fs-2"></i></span>
        <div><h1 class="h2 fw-bold mb-1"><?= esc($community['community_name']) ?></h1><p class="text-secondary mb-2">Dikelola oleh <?= esc($community['owner_name'] ?? 'pengelola') ?></p><div class="small text-secondary"><?= (int) $community['member_count'] ?> anggota · <?= (int) $community['event_count'] ?> acara</div></div>
      </div>
      <div>
        <?php if ($authUser && (int) $community['owner_id'] === (int) $authUser['id']): ?>
          <span class="badge text-bg-light border"><i class="bi bi-star-fill text-warning"></i> Pemilik</span>
        <?php elseif ($isMember): ?>
          <form method="post" action="<?= base_url('communities/' . $community['slug'] . '/leave') ?>" data-confirm="Keluar dari komunitas ini?"><?= csrf_field() ?><button class="btn btn-outline-secondary"><i class="bi bi-box-arrow-right"></i> Keluar</button></form>
        <?php elseif ($authUser): ?>
          <form method="post" action="<?= base_url('communities/' . $community['slug'] . '/join') ?>"><?= csrf_field() ?><button class="btn btn-primary"><i class="bi bi-person-plus"></i> Gabung komunitas</button></form>
        <?php else: ?>
          <a class="btn btn-primary" href="<?= base_url('login') ?>"><i class="bi bi-person-plus"></i> Masuk untuk bergabung</a>
        <?php endif ?>
      </div>
    </div>
    <?php if ($community['description']): ?><hr><div style="white-space:pre-line"><?= esc($community['description']) ?></div><?php endif ?>
  </div></section>

  <h2 class="h4 fw-bold mb-3">Acara komunitas</h2>
  <div class="row g-4">
    <?php foreach ($events as $event): ?><div class="col-sm-6 col-lg-4"><?= view('partials/event_card', ['e' => $event]) ?></div><?php endforeach ?>
    <?php if (! $events): ?><div class="col"><div class="card card-body text-secondary">Belum ada acara publik dari komunitas ini.</div></div><?php endif ?>
  </div>
</div>
<?= $this->endSection() ?>
