<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php $c = $community ?? []; $v = static fn ($key, $default = '') => old($key, $c[$key] ?? $default); ?>
<form method="post" action="<?= base_url($community ? 'admin/communities/' . $community['id'] : 'admin/communities') ?>">
  <?= csrf_field() ?>
  <?php if ($community): ?><input type="hidden" name="_method" value="PUT"><?php endif ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card"><div class="card-header">Informasi Komunitas</div><div class="card-body">
        <div class="mb-3"><label class="form-label">Nama komunitas *</label><input name="community_name" class="form-control" value="<?= esc($v('community_name')) ?>" required minlength="3" maxlength="120"></div>
        <div><label class="form-label">Deskripsi</label><textarea name="description" rows="6" class="form-control" maxlength="5000"><?= esc($v('description')) ?></textarea></div>
      </div></div>
    </div>
    <div class="col-lg-4">
      <div class="card"><div class="card-header">Pengelola</div><div class="card-body">
        <?php if (has_role('admin')): ?>
          <label class="form-label">Pemilik komunitas</label>
          <select name="owner_id" class="form-select"><option value="">Saya sendiri</option><?php foreach ($organizers as $organizer): ?><option value="<?= $organizer['id'] ?>" <?= (string) $v('owner_id', $c['owner_id'] ?? '') === (string) $organizer['id'] ? 'selected' : '' ?>><?= esc($organizer['name']) ?></option><?php endforeach ?></select>
          <div class="form-text mb-3">Admin dapat mengelola semua komunitas. Organizer hanya mengelola komunitas miliknya.</div>
        <?php else: ?>
          <p class="mb-3">Komunitas ini akan dimiliki oleh akun Anda.</p>
        <?php endif ?>
        <button class="btn btn-primary w-100"><i class="bi bi-save"></i> Simpan</button>
        <a href="<?= base_url('admin/communities') ?>" class="btn btn-light border w-100 mt-2">Batal</a>
      </div></div>
    </div>
  </div>
</form>
<?= $this->endSection() ?>
