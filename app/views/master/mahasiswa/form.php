<?php
/**
 * @var array<string, mixed> $isian
 * @var array<string, string> $galat
 * @var bool $baru
 * @var array<int, string> $daftarProdi
 */
$aksi = $baru ? '/mahasiswa/tambah' : '/mahasiswa/' . rawurlencode((string) $isian['nim']) . '/ubah';
$kelas = static fn (string $f): string => isset($galat[$f]) ? ' is-invalid' : '';
?>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(url('/mahasiswa')) ?>">Mahasiswa</a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= $baru ? 'Tambah' : 'Ubah' ?></li>
  </ol>
</nav>

<h1 class="h3 mb-3"><?= $baru ? 'Tambah Mahasiswa' : 'Ubah Mahasiswa' ?></h1>

<form method="post" action="<?= e(url($aksi)) ?>" class="card card-body" style="max-width: 640px" novalidate>
  <?= csrf_field() ?>

  <div class="mb-3">
    <label for="nim" class="form-label">NIM</label>
    <input type="text" id="nim" name="nim" inputmode="numeric" maxlength="10"
           class="form-control<?= $kelas('nim') ?>" value="<?= e((string) $isian['nim']) ?>"
           <?= $baru ? 'required' : 'readonly' ?>>
    <?php if (isset($galat['nim'])) : ?><div class="invalid-feedback"><?= e($galat['nim']) ?></div><?php endif; ?>
    <?php if (!$baru) : ?><div class="form-text">NIM tidak dapat diubah.</div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label for="nama" class="form-label">Nama</label>
    <input type="text" id="nama" name="nama" maxlength="60" required
           class="form-control<?= $kelas('nama') ?>" value="<?= e((string) $isian['nama']) ?>">
    <?php if (isset($galat['nama'])) : ?><div class="invalid-feedback"><?= e($galat['nama']) ?></div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label for="prodi" class="form-label">Program Studi</label>
    <input type="text" id="prodi" name="prodi" maxlength="40" list="daftarProdi" required
           class="form-control<?= $kelas('prodi') ?>" value="<?= e((string) $isian['prodi']) ?>">
    <datalist id="daftarProdi">
      <?php foreach ($daftarProdi as $p) : ?><option value="<?= e($p) ?>"><?php endforeach; ?>
    </datalist>
    <?php if (isset($galat['prodi'])) : ?><div class="invalid-feedback"><?= e($galat['prodi']) ?></div><?php endif; ?>
  </div>

  <div class="mb-4">
    <label for="angkatan" class="form-label">Angkatan</label>
    <input type="number" id="angkatan" name="angkatan" min="2000" max="2100" required
           class="form-control<?= $kelas('angkatan') ?>" value="<?= e((string) $isian['angkatan']) ?>">
    <?php if (isset($galat['angkatan'])) : ?><div class="invalid-feedback"><?= e($galat['angkatan']) ?></div><?php endif; ?>
  </div>

  <div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a class="btn btn-outline-secondary" href="<?= e(url('/mahasiswa')) ?>">Batal</a>
  </div>
</form>
