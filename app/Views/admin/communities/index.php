<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-end mb-3">
  <a href="<?= base_url('admin/communities/new') ?>" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Tambah Komunitas</a>
</div>
<div class="card"><div class="card-body table-responsive">
  <table class="table align-middle datatable">
    <thead><tr><th>Komunitas</th><th>Pemilik</th><th>Anggota</th><th>Acara</th><th></th></tr></thead>
    <tbody><?php foreach ($communities as $community): ?>
      <tr>
        <td><div class="fw-semibold"><?= esc($community['community_name']) ?></div><div class="small text-secondary"><?= esc($community['description'] ?: 'Belum ada deskripsi.') ?></div></td>
        <td><?= esc($community['owner_name'] ?? '-') ?></td>
        <td><?= (int) $community['member_count'] ?></td>
        <td><?= (int) $community['event_count'] ?></td>
        <td class="text-end text-nowrap">
          <a href="<?= base_url('communities/' . $community['slug']) ?>" target="_blank" class="btn btn-sm btn-light border" title="Lihat halaman publik"><i class="bi bi-box-arrow-up-right"></i></a>
          <a href="<?= base_url('admin/communities/' . $community['id'] . '/edit') ?>" class="btn btn-sm btn-light border" title="Ubah"><i class="bi bi-pencil"></i></a>
          <form method="post" action="<?= base_url('admin/communities/' . $community['id']) ?>" class="d-inline" data-confirm="Hapus komunitas ini?"><?= csrf_field() ?><input type="hidden" name="_method" value="DELETE"><button class="btn btn-sm btn-light border text-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>
        </td>
      </tr>
    <?php endforeach ?></tbody>
  </table>
  <?php if (! $communities): ?><div class="text-center text-secondary py-4">Belum ada komunitas. Buat komunitas sebelum membuat acara.</div><?php endif ?>
</div></div>
<?= $this->endSection() ?>
