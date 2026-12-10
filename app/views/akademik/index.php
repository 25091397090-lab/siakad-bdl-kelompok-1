<?php
/** @var array<int, array<string, mixed>> $daftarMahasiswa */
/** @var string $cari */
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3 mb-1">Profil &amp; Transkrip Mahasiswa</h1>
    <p class="text-muted mb-0">Pilih mahasiswa untuk melihat profil akademik per semester atau transkrip nilai.</p>
  </div>
</div>

<form method="get" action="<?= e(url('/akademik/mahasiswa')) ?>" class="row g-2 mb-3">
  <div class="col-md-5">
    <input type="text" name="cari" class="form-control" placeholder="Cari NIM, nama, atau prodi..." value="<?= e($cari) ?>">
  </div>
  <div class="col-auto">
    <button type="submit" class="btn btn-primary">Cari</button>
    <?php if ($cari !== '') : ?>
      <a href="<?= e(url('/akademik/mahasiswa')) ?>" class="btn btn-outline-secondary">Reset</a>
    <?php endif; ?>
  </div>
</form>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>NIM</th>
          <th>Nama Mahasiswa</th>
          <th>Program Studi</th>
          <th>Angkatan</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($daftarMahasiswa)) : ?>
          <tr>
            <td colspan="5" class="text-center text-muted py-4">Belum ada data mahasiswa.</td>
          </tr>
        <?php else : ?>
          <?php foreach ($daftarMahasiswa as $mhs) : ?>
            <tr>
              <td><?= e($mhs['nim']) ?></td>
              <td><?= e($mhs['nama']) ?></td>
              <td><?= e($mhs['prodi']) ?></td>
              <td><?= e((string) $mhs['angkatan']) ?></td>
              <td class="text-end">
                <a href="<?= e(url('/akademik/mahasiswa/' . $mhs['nim'])) ?>" class="btn btn-sm btn-primary">Profil Akademik</a>
                <a href="<?= e(url('/akademik/mahasiswa/' . $mhs['nim'] . '/transkrip')) ?>" class="btn btn-sm btn-outline-secondary">Transkrip</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>