<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
  <h1 class="h3 fw-bold mb-1">Jelajahi Komunitas</h1>
  <p class="text-secondary mb-4">Temukan komunitas, bergabung, dan ikuti acara mereka.</p>
  <div class="row g-4">
    <?php foreach ($communities as $community): ?>
      <div class="col-sm-6 col-lg-4">
        <article class="card h-100">
          <div class="card-body d-flex flex-column">
            <div class="d-flex align-items-start gap-3 mb-3"><span class="rounded-circle bg-primary-subtle text-primary p-3"><i class="bi bi-people fs-4"></i></span><div><h2 class="h5 fw-bold mb-1"><?= esc($community['community_name']) ?></h2><div class="small text-secondary">Dikelola <?= esc($community['owner_name'] ?? 'pengelola') ?></div></div></div>
            <p class="text-secondary flex-grow-1"><?= esc($community['description'] ?: 'Komunitas Hangout untuk berbagi kegiatan dan acara.') ?></p>
            <div class="small text-secondary mb-3"><?= (int) $community['member_count'] ?> anggota · <?= (int) $community['event_count'] ?> acara</div>
            <a href="<?= base_url('communities/' . $community['slug']) ?>" class="btn btn-outline-primary">Lihat komunitas</a>
          </div>
        </article>
      </div>
    <?php endforeach ?>
    <?php if (! $communities): ?><div class="col"><div class="card card-body text-center text-secondary py-5">Belum ada komunitas.</div></div><?php endif ?>
  </div>
  <div class="mt-4 d-flex justify-content-center"><?= $pager->links('default', 'default_full') ?></div>
</div>
<?= $this->endSection() ?>
