<?php
/** @var array<string, mixed> $mahasiswa */
/** @var array<int, array<string, mixed>> $daftarMk */
/** @var int $totalSks */
/** @var float|null $rataTertimbang */
?>
<div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
  <div>
    <h1 class="h3 mb-1">Transkrip Akademik Sementara</h1>
    <p class="text-muted mb-0">Rekap seluruh mata kuliah yang telah ditempuh</p>
  </div>
  <div class="d-flex gap-2">
    <button type="button" onclick="window.print()" class="btn btn-primary">Cetak Transkrip</button>
    <a href="<?= e(url('/akademik/mahasiswa/' . $mahasiswa['nim'])) ?>" class="btn btn-outline-secondary">Kembali ke Profil</a>
  </div>
</div>

<div class="card mb-3">
  <div class="card-body">
    <table class="table table-sm table-borderless mb-0">
      <tr><th style="width: 160px;">NIM</th><td>: <?= e($mahasiswa['nim']) ?></td></tr>
      <tr><th>Nama Mahasiswa</th><td>: <?= e($mahasiswa['nama']) ?></td></tr>
      <tr><th>Program Studi</th><td>: <?= e($mahasiswa['prodi']) ?></td></tr>
      <tr><th>Angkatan</th><td>: <?= e((string) $mahasiswa['angkatan']) ?></td></tr>
    </table>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-bordered align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Semester</th>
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
            <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat pengambilan mata kuliah.</td>
          </tr>
        <?php else : ?>
          <?php foreach ($daftarMk as $mk) : ?>
            <tr>
              <td><?= e($mk['semester']) ?></td>
              <td><?= e($mk['kode_mk']) ?></td>
              <td><?= e($mk['nama_mk']) ?></td>
              <td class="text-center"><?= e((string) $mk['sks']) ?></td>
              <td class="text-end"><?= e(nilai_tampil($mk['nilai_angka'])) ?></td>
              <td class="text-center fw-semibold"><?= e(nilai_huruf($mk['nilai_angka'])) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
      <tfoot class="table-light fw-bold">
        <tr>
          <td colspan="3" class="text-end">Total SKS / Rata-rata Tertimbang (Soal 2i)</td>
          <td class="text-center"><?= e((string) $totalSks) ?></td>
          <td class="text-end"><?= e(nilai_tampil($rataTertimbang)) ?></td>
          <td></td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>