<?php
/**
 * @var array<int, array<string, mixed>> $daftar
 * @var \App\Core\Paginator $paginator
 * @var string $cari
 * @var string $prodi
 * @var array<int, string> $daftarProdi
 */
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3 mb-0">Master Data Mahasiswa</h1>
    <p class="text-muted mb-0">Kelola data mahasiswa program studi.</p>
  </div>
  <a class="btn btn-primary" href="<?= e(url('/mahasiswa/tambah')) ?>">+ Tambah Mahasiswa</a>
</div>

<form method="get" class="card card-body mb-3">
  <div class="row g-2 align-items-end">
    <div class="col-md-5">
      <label for="cari" class="form-label mb-1">Cari</label>
      <input type="text" id="cari" name="cari" class="form-control" placeholder="NIM atau nama..." value="<?= e($cari) ?>">
    </div>
    <div class="col-md-4">
      <label for="prodi" class="form-label mb-1">Program Studi</label>
      <select id="prodi" name="prodi" class="form-select">
        <option value="">Semua</option>
        <?php foreach ($daftarProdi as $p) : ?>
          <option value="<?= e($p) ?>"<?= $p === $prodi ? ' selected' : '' ?>><?= e($p) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-primary">Terapkan</button>
      <a class="btn btn-outline-secondary" href="<?= e(url('/mahasiswa')) ?>">Reset</a>
    </div>
  </div>
</form>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>NIM</th>
          <th>Nama</th>
          <th>Program Studi</th>
          <th>Angkatan</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($daftar === []) : ?>
          <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data mahasiswa yang cocok.</td></tr>
        <?php endif; ?>
        <?php foreach ($daftar as $m) : ?>
          <tr>
            <td><?= e((string) $m['nim']) ?></td>
            <td><?= e((string) $m['nama']) ?></td>
            <td><?= e((string) $m['prodi']) ?></td>
            <td><?= e((string) $m['angkatan']) ?></td>
            <td class="text-end text-nowrap">
              <a class="btn btn-sm btn-outline-primary" href="<?= e(url('/mahasiswa/' . rawurlencode((string) $m['nim']) . '/ubah')) ?>">Ubah</a>
              <button type="button" class="btn btn-sm btn-outline-danger"
                      data-hapus-url="<?= e(url('/mahasiswa/' . rawurlencode((string) $m['nim']) . '/hapus')) ?>"
                      data-hapus-nama="<?= e($m['nama'] . ' (' . $m['nim'] . ')') ?>">Hapus</button>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card-footer d-flex justify-content-between align-items-center">
    <small class="text-muted">
      Menampilkan <?= count($daftar) ?> dari <?= number_format($paginator->total, 0, ',', '.') ?> mahasiswa
    </small>
    <?php require APP_PATH . '/views/partials/pagination.php'; ?>
  </div>
</div>

<?php require APP_PATH . '/views/partials/modal_hapus.php'; ?>
