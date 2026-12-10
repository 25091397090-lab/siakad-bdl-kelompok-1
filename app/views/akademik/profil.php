<?php
/** @var array<string, mixed> $mahasiswa */
/** @var array<int, string> $daftarSemester */
/** @var string $semesterAktif */
/** @var array<int, array<string, mixed>> $daftarMk */
/** @var int $totalSks */
/** @var float|null $rataTertimbang */
?>
<div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
  <div>
    <h1 class="h3 mb-1">Profil Akademik Mahasiswa</h1>
    <p class="text-muted mb-0">Ringkasan studi per semester (Soal 2e &amp; Soal 2i)</p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= e(url('/akademik/mahasiswa/' . $mahasiswa['nim'] . '/transkrip')) ?>" class="btn btn-outline-primary">Lihat Transkrip</a>
    <button type="button" onclick="window.print()" class="btn btn-secondary">Cetak KRS</button>
    <a href="<?= e(url('/akademik/mahasiswa')) ?>" class="btn btn-outline-secondary">Kembali</a>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body">
    <div class="row">
      <div class="col-md-6">
        <table class="table table-sm table-borderless mb-0">
          <tr><th style="width: 150px;">NIM</th><td>: <?= e($mahasiswa['nim']) ?></td></tr>
          <tr><th>Nama</th><td>: <?= e($mahasiswa['nama']) ?></td></tr>
          <tr><th>Program Studi</th><td>: <?= e($mahasiswa['prodi']) ?></td></tr>
          <tr><th>Angkatan</th><td>: <?= e((string) $mahasiswa['angkatan']) ?></td></tr>
        </table>
      </div>
      <div class="col-md-6 d-flex align-items-end justify-content-md-end mt-3 mt-md-0 d-print-none">
        <form method="get" class="d-flex align-items-center gap-2">
          <label for="semester" class="form-label mb-0 fw-semibold">Semester:</label>
          <select id="semester" name="semester" class="form-select" onchange="this.form.submit()">
            <?php $opsiSemester = !empty($daftarSemester) ? $daftarSemester : [$semesterAktif]; ?>
            <?php foreach ($opsiSemester as $sem) : ?>
              <option value="<?= e($sem) ?>"<?= $sem === $semesterAktif ? ' selected' : '' ?>><?= e($sem) ?></option>
            <?php endforeach; ?>
          </select>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <div class="card border-primary">
      <div class="card-body">
        <div class="text-muted small">Total SKS Semester <?= e($semesterAktif) ?> (Soal 2e)</div>
        <div class="fs-3 fw-bold text-primary"><?= e((string) $totalSks) ?> SKS</div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card border-success">
      <div class="card-body">
        <div class="text-muted small">Rata-rata Tertimbang SKS (Soal 2i)</div>
        <div class="fs-3 fw-bold text-success"><?= e(nilai_tampil($rataTertimbang)) ?></div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header fw-semibold">Kartu Rencana Studi — Semester <?= e($semesterAktif) ?></div>
  <div class="table-responsive">
    <table class="table table-bordered align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Kode</th>
          <th>Mata Kuliah</th>
          <th class="text-center">SKS</th>
          <th class="text-end">Nilai</th>
          <th class="text-center">Huruf</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($daftarMk)) : ?>
          <tr>
            <td colspan="5" class="text-center text-muted py-4">Tidak ada mata kuliah pada semester ini.</td>
          </tr>
        <?php else : ?>
          <?php foreach ($daftarMk as $mk) : ?>
            <tr>
              <td><?= e($mk['kode_mk']) ?></td>
              <td><?= e($mk['nama_mk']) ?></td>
              <td class="text-center"><?= e((string) $mk['sks']) ?></td>
              <td class="text-end"><?= e(nilai_tampil($mk['nilai_angka'])) ?></td>
              <td class="text-center fw-semibold"><?= e(nilai_huruf($mk['nilai_angka'])) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>