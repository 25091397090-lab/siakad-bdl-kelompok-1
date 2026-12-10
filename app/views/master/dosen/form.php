<?php
/**
 * @var array<string, mixed> $isian
 * @var array<string, string> $galat
 * @var bool $baru
 */
$aksi = $baru ? '/dosen/tambah' : '/dosen/' . rawurlencode((string) $isian['nidn']) . '/ubah';
$kelas = static fn (string $f): string => isset($galat[$f]) ? ' is-invalid' : '';
?>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(url('/dosen')) ?>">Dosen</a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= $baru ? 'Tambah' : 'Ubah' ?></li>
  </ol>
</nav>

<h1 class="h3 mb-3"><?= $baru ? 'Tambah Dosen' : 'Ubah Dosen' ?></h1>

<form method="post" action="<?= e(url($aksi)) ?>" class="card card-body" style="max-width: 640px" novalidate>
  <?= csrf_field() ?>

  <div class="mb-3">
    <label for="nidn" class="form-label">NIDN</label>
    <input type="text" id="nidn" name="nidn" inputmode="numeric" maxlength="10"
           class="form-control<?= $kelas('nidn') ?>" value="<?= e((string) $isian['nidn']) ?>"
           <?= $baru ? 'required' : 'readonly' ?>>
    <?php if (isset($galat['nidn'])) : ?><div class="invalid-feedback"><?= e($galat['nidn']) ?></div><?php endif; ?>
    <?php if (!$baru) : ?><div class="form-text">NIDN tidak dapat diubah.</div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label for="nama_dosen" class="form-label">Nama Dosen</label>
    <input type="text" id="nama_dosen" name="nama_dosen" maxlength="60" required
           class="form-control<?= $kelas('nama_dosen') ?>" value="<?= e((string) $isian['nama_dosen']) ?>">
    <?php if (isset($galat['nama_dosen'])) : ?><div class="invalid-feedback"><?= e($galat['nama_dosen']) ?></div><?php endif; ?>
  </div>

  <div class="mb-4">
    <label for="email" class="form-label">Email</label>
    <input type="email" id="email" name="email" maxlength="80" required
           class="form-control<?= $kelas('email') ?>" value="<?= e((string) $isian['email']) ?>">
    <?php if (isset($galat['email'])) : ?><div class="invalid-feedback"><?= e($galat['email']) ?></div><?php endif; ?>
  </div>

  <div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a class="btn btn-outline-secondary" href="<?= e(url('/dosen')) ?>">Batal</a>
  </div>
</form>
