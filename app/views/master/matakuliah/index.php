<?php
/**
 * @var array<int, array<string, mixed>> $daftar
 * @var \App\Core\Paginator $paginator
 * @var string $cari
 * @var string $nidn
 * @var array<int, array<string, mixed>> $pilihanDosen
 */
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3 mb-0">Master Data Mata Kuliah</h1>
    <p class="text-muted mb-0">Daftar mata kuliah beserta dosen pengampunya.</p>
  </div>
  <a class="btn btn-primary" href="<?= e(url('/matakuliah/tambah')) ?>">+ Tambah Mata Kuliah</a>
</div>

<form method="get" class="card card-body mb-3">
  <div class="row g-2 align-items-end">
    <div class="col-md-5">
      <label for="cari" class="form-label mb-1">Cari</label>
      <input type="text" id="cari" name="cari" class="form-control" placeholder="Kode, nama MK, atau dosen..." value="<?= e($cari) ?>">
    </div>
    <div class="col-md-4">
      <label for="nidn" class="form-label mb-1">Dosen Pengampu</label>
      <select id="nidn" name="nidn" class="form-select">
        <option value="">Semua</option>
        <?php foreach ($pilihanDosen as $d) : ?>
          <option value="<?= e((string) $d['nidn']) ?>"<?= (string) $d['nidn'] === $nidn ? ' selected' : '' ?>>
            <?= e((string) $d['nama_dosen']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-primary">Terapkan</button>
      <a class="btn btn-outline-secondary" href="<?= e(url('/matakuliah')) ?>">Reset</a>
    </div>
  </div>
</form>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Kode MK</th>
          <th>Nama Mata Kuliah</th>
          <th class="text-center">SKS</th>
          <th>Dosen Pengampu</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($daftar === []) : ?>
          <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data mata kuliah yang cocok.</td></tr>
        <?php endif; ?>
        <?php foreach ($daftar as $m) : ?>
          <tr>
            <td><?= e((string) $m['kode_mk']) ?></td>
            <td><?= e((string) $m['nama_mk']) ?></td>
            <td class="text-center"><?= (int) $m['sks'] ?></td>
            <td><?= e((string) $m['nama_dosen']) ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-sm btn-outline-primary" href="<?= e(url('/matakuliah/' . rawurlencode((string) $m['kode_mk']) . '/ubah')) ?>">Ubah</a>
              <button type="button" class="btn btn-sm btn-outline-danger"
                      data-hapus-url="<?= e(url('/matakuliah/' . rawurlencode((string) $m['kode_mk']) . '/hapus')) ?>"
                      data-hapus-nama="<?= e($m['nama_mk'] . ' (' . $m['kode_mk'] . ')') ?>">Hapus</button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer d-flex justify-content-between align-items-center">
    <small class="text-muted">
      Menampilkan <?= count($daftar) ?> dari <?= number_format($paginator->total, 0, ',', '.') ?> mata kuliah
    </small>
    <?php require APP_PATH . '/views/partials/pagination.php'; ?>
  </div>
</div>

<?php require APP_PATH . '/views/partials/modal_hapus.php'; ?>
