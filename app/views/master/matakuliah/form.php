<?php
/**
 * @var array<string, mixed> $isian
 * @var array<string, string> $galat
 * @var bool $baru
 * @var array<int, array<string, mixed>> $pilihanDosen
 */
$aksi = $baru ? '/matakuliah/tambah' : '/matakuliah/' . rawurlencode((string) $isian['kode_mk']) . '/ubah';
$kelas = static fn (string $f): string => isset($galat[$f]) ? ' is-invalid' : '';
?>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(url('/matakuliah')) ?>">Mata Kuliah</a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= $baru ? 'Tambah' : 'Ubah' ?></li>
  </ol>
</nav>

<h1 class="h3 mb-3"><?= $baru ? 'Tambah Mata Kuliah' : 'Ubah Mata Kuliah' ?></h1>

<form method="post" action="<?= e(url($aksi)) ?>" class="card card-body" style="max-width: 640px" novalidate>
  <?= csrf_field() ?>

  <div class="mb-3">
    <label for="kode_mk" class="form-label">Kode MK</label>
    <input type="text" id="kode_mk" name="kode_mk" maxlength="6" style="text-transform: uppercase"
           class="form-control<?= $kelas('kode_mk') ?>" value="<?= e((string) $isian['kode_mk']) ?>"
           <?= $baru ? 'required' : 'readonly' ?>>
    <?php if (isset($galat['kode_mk'])) : ?><div class="invalid-feedback"><?= e($galat['kode_mk']) ?></div><?php endif; ?>
    <?php if (!$baru) : ?><div class="form-text">Kode MK tidak dapat diubah.</div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label for="nama_mk" class="form-label">Nama Mata Kuliah</label>
    <input type="text" id="nama_mk" name="nama_mk" maxlength="60" required
           class="form-control<?= $kelas('nama_mk') ?>" value="<?= e((string) $isian['nama_mk']) ?>">
    <?php if (isset($galat['nama_mk'])) : ?><div class="invalid-feedback"><?= e($galat['nama_mk']) ?></div><?php endif; ?>
  </div>

  <div class="mb-3">
    <label for="sks" class="form-label">SKS</label>
    <input type="number" id="sks" name="sks" min="1" max="6" required
           class="form-control<?= $kelas('sks') ?>" value="<?= e((string) $isian['sks']) ?>">
    <?php if (isset($galat['sks'])) : ?><div class="invalid-feedback"><?= e($galat['sks']) ?></div><?php endif; ?>
  </div>

  <div class="mb-4">
    <label for="nidn" class="form-label">Dosen Pengampu</label>
    <select id="nidn" name="nidn" required class="form-select<?= $kelas('nidn') ?>">
      <option value="">Pilih dosen...</option>
      <?php foreach ($pilihanDosen as $d) : ?>
        <option value="<?= e((string) $d['nidn']) ?>"<?= (string) $d['nidn'] === (string) $isian['nidn'] ? ' selected' : '' ?>>
          <?= e((string) $d['nama_dosen']) ?> (<?= e((string) $d['nidn']) ?>)
        </option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($galat['nidn'])) : ?><div class="invalid-feedback"><?= e($galat['nidn']) ?></div><?php endif; ?>
  </div>

  <div class="d-flex gap-2">
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a class="btn btn-outline-secondary" href="<?= e(url('/matakuliah')) ?>">Batal</a>
  </div>
</form>
