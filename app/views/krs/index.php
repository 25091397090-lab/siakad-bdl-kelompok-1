<?php
/** @var array<int, array<string, mixed>> $daftarMahasiswa */
/** @var array<int, array<string, mixed>> $daftarMataKuliah */
/** @var array<int, string> $daftarSemester */
/** @var string $nimAktif */
/** @var string $semesterAktif */
/** @var array<string, mixed>|null $mahasiswaAktif */
/** @var array<int, array<string, mixed>> $daftarKrs */
/** @var int $totalSks */
/** @var float|null $rataTertimbang */
/** @var array<int, string> $kodeSudahDiambil */
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3 mb-1">Kartu Rencana Studi (KRS) &amp; Input Nilai</h1>
    <p class="text-muted mb-0">Kelola pengambilan mata kuliah dan pengisian nilai mahasiswa per semester.</p>
  </div>
  <?php if ($mahasiswaAktif !== null) : ?>
    <a href="<?= e(url('/akademik/mahasiswa/' . $mahasiswaAktif['nim'] . '?semester=' . urlencode($semesterAktif))) ?>" class="btn btn-outline-primary">
      Lihat Profil Akademik
    </a>
  <?php endif; ?>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form method="get" action="<?= e(url('/krs')) ?>" class="row g-3 align-items-end">
      <div class="col-md-5">
        <label for="nim" class="form-label fw-semibold">Pilih Mahasiswa</label>
        <select id="nim" name="nim" class="form-select" onchange="this.form.submit()">
          <?php foreach ($daftarMahasiswa as $mhs) : ?>
            <option value="<?= e($mhs['nim']) ?>"<?= $mhs['nim'] === $nimAktif ? ' selected' : '' ?>>
              <?= e($mhs['nim'] . ' - ' . $mhs['nama'] . ' (' . $mhs['prodi'] . ')') ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-4">
        <label for="semester" class="form-label fw-semibold">Semester</label>
        <select id="semester" name="semester" class="form-select" onchange="this.form.submit()">
          <?php foreach ($daftarSemester as $sem) : ?>
            <option value="<?= e($sem) ?>"<?= $sem === $semesterAktif ? ' selected' : '' ?>><?= e($sem) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-primary w-100">Tampilkan KRS</button>
      </div>
    </form>
  </div>
</div>

<?php if ($mahasiswaAktif !== null) : ?>
  <div class="card mb-3">
    <div class="card-header fw-semibold">Tambah Mata Kuliah ke KRS</div>
    <div class="card-body">
      <form method="post" action="<?= e(url('/krs')) ?>" class="row g-2 align-items-end">
        <?= csrf_field() ?>
        <input type="hidden" name="nim" value="<?= e($mahasiswaAktif['nim']) ?>">
        <input type="hidden" name="semester" value="<?= e($semesterAktif) ?>">
        <div class="col-md-9">
          <label for="kode_mk" class="form-label">Mata Kuliah Tersedia</label>
          <select id="kode_mk" name="kode_mk" class="form-select" required>
            <option value="">-- Pilih Mata Kuliah --</option>
            <?php foreach ($daftarMataKuliah as $mk) : ?>
              <?php $terambil = in_array($mk['kode_mk'], $kodeSudahDiambil, true); ?>
              <option value="<?= e($mk['kode_mk']) ?>"<?= $terambil ? ' disabled' : '' ?>>
                <?= e($mk['kode_mk'] . ' - ' . $mk['nama_mk'] . ' (' . $mk['sks'] . ' SKS | ' . $mk['nama_dosen'] . ')') ?>
                <?= $terambil ? ' [Sudah Diambil]' : '' ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <button type="submit" class="btn btn-success w-100">+ Tambah ke KRS</button>
        </div>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <span class="fw-semibold">Daftar KRS: <?= e($mahasiswaAktif['nama']) ?> (<?= e($semesterAktif) ?>)</span>
      <span class="badge bg-primary fs-6">Total: <?= e((string) $totalSks) ?> SKS | Rata-rata: <?= e(nilai_tampil($rataTertimbang)) ?></span>
    </div>
    <div class="table-responsive">
      <table class="table table-bordered align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Kode</th>
            <th>Mata Kuliah</th>
            <th>Dosen Pengampu</th>
            <th class="text-center">SKS</th>
            <th style="width: 210px;">Input Nilai (0–100)</th>
            <th class="text-center">Huruf</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($daftarKrs)) : ?>
            <tr>
              <td colspan="7" class="text-center text-muted py-4">Belum ada mata kuliah yang diambil pada semester ini.</td>
            </tr>
          <?php else : ?>
            <?php foreach ($daftarKrs as $row) : ?>
              <tr>
                <td><?= e($row['kode_mk']) ?></td>
                <td><?= e($row['nama_mk']) ?></td>
                <td><?= e($row['nama_dosen']) ?></td>
                <td class="text-center"><?= e((string) $row['sks']) ?></td>
                <td>
                  <form method="post" action="<?= e(url('/krs/nilai')) ?>" class="d-flex gap-1">
                    <?= csrf_field() ?>
                    <input type="hidden" name="nim" value="<?= e($row['nim']) ?>">
                    <input type="hidden" name="kode_mk" value="<?= e($row['kode_mk']) ?>">
                    <input type="hidden" name="semester" value="<?= e($row['semester']) ?>">
                    <input
                      type="number"
                      name="nilai_angka"
                      step="0.01"
                      min="0"
                      max="100"
                      class="form-control form-control-sm text-end"
                      placeholder="Kosong"
                      value="<?= $row['nilai_angka'] !== null ? e((string) $row['nilai_angka']) : '' ?>"
                    >
                    <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                  </form>
                </td>
                <td class="text-center fw-bold"><?= e(nilai_huruf($row['nilai_angka'])) ?></td>
                <td class="text-end">
                  <form method="post" action="<?= e(url('/krs/hapus')) ?>" onsubmit="return confirm('Hapus mata kuliah ini dari KRS?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="nim" value="<?= e($row['nim']) ?>">
                    <input type="hidden" name="kode_mk" value="<?= e($row['kode_mk']) ?>">
                    <input type="hidden" name="semester" value="<?= e($row['semester']) ?>">
                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>