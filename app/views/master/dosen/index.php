<?php
/**
 * @var array<int, array<string, mixed>> $daftar
 * @var \App\Core\Paginator $paginator
 * @var string $cari
 * @var bool $modeBeban
 * @var int $minimal
 */
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3 mb-0">Master Data Dosen</h1>
    <p class="text-muted mb-0">Kelola data dosen beserta beban mengajarnya.</p>
  </div>
  <a class="btn btn-primary" href="<?= e(url('/dosen/tambah')) ?>">+ Tambah Dosen</a>
</div>

<form method="get" class="card card-body mb-3">
  <div class="row g-2 align-items-end">
    <div class="col-md-4">
      <label for="cari" class="form-label mb-1">Cari</label>
      <input type="text" id="cari" name="cari" class="form-control" placeholder="NIDN, nama, atau email..." value="<?= e($cari) ?>">
    </div>
    <div class="col-md-4">
      <label for="minimal" class="form-label mb-1">Beban mengajar</label>
      <div class="input-group">
        <div class="input-group-text">
          <input class="form-check-input mt-0" type="checkbox" name="beban" value="1" id="beban"
                 aria-label="Hanya dosen dengan beban minimal"<?= $modeBeban ? ' checked' : '' ?>>
        </div>
        <span class="input-group-text">Minimal</span>
        <input type="number" id="minimal" name="minimal" min="1" max="20" class="form-control" value="<?= e((string) $minimal) ?>">
        <span class="input-group-text">MK</span>
      </div>
    </div>
    <div class="col-md-4 d-flex gap-2">
      <button type="submit" class="btn btn-primary">Terapkan</button>
      <a class="btn btn-outline-secondary" href="<?= e(url('/dosen')) ?>">Reset</a>
    </div>
  </div>
</form>

<?php if ($modeBeban) : ?>
  <div class="alert alert-info py-2">
    Menampilkan dosen yang mengampu minimal <strong><?= e((string) $minimal) ?></strong> mata kuliah
  </div>
<?php endif; ?>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>NIDN</th>
          <th>Nama Dosen</th>
          <th>Email</th>
          <th class="text-center">Jumlah MK</th>
          <th class="text-center">Total SKS</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($daftar === []) : ?>
          <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data dosen yang cocok.</td></tr>
        <?php endif; ?>
        <?php foreach ($daftar as $d) : ?>
          <tr>
            <td><?= e((string) $d['nidn']) ?></td>
            <td><?= e((string) $d['nama_dosen']) ?></td>
            <td><?= e((string) $d['email']) ?></td>
            <td class="text-center">
              <span class="badge <?= (int) $d['jumlah_mk'] >= 2 ? 'text-bg-primary' : 'text-bg-secondary' ?>">
                <?= (int) $d['jumlah_mk'] ?>
              </span>
            </td>
            <td class="text-center"><?= (int) $d['total_sks'] ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-sm btn-outline-primary" href="<?= e(url('/dosen/' . rawurlencode((string) $d['nidn']) . '/ubah')) ?>">Ubah</a>
              <button type="button" class="btn btn-sm btn-outline-danger"
                      data-hapus-url="<?= e(url('/dosen/' . rawurlencode((string) $d['nidn']) . '/hapus')) ?>"
                      data-hapus-nama="<?= e($d['nama_dosen'] . ' (' . $d['nidn'] . ')') ?>">Hapus</button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer d-flex justify-content-between align-items-center">
    <small class="text-muted">
      Menampilkan <?= count($daftar) ?> dari <?= number_format($paginator->total, 0, ',', '.') ?> dosen
    </small>
    <?php require APP_PATH . '/views/partials/pagination.php'; ?>
  </div>
</div>

<?php require APP_PATH . '/views/partials/modal_hapus.php'; ?>
