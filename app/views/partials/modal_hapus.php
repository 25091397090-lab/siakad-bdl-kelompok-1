<?php
/**
 * Jendela modal konfirmasi hapus (dipakai semua halaman master).
 *
 * Pemakaian di view daftar:
 *   <button type="button" class="btn btn-sm btn-outline-danger"
 *           data-hapus-url="<?= e(url('/mahasiswa/' . $nim . '/hapus')) ?>"
 *           data-hapus-nama="<?= e($nama) ?>">Hapus</button>
 *   <?php require APP_PATH . '/views/partials/modal_hapus.php'; ?>
 */
?>
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusJudul" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" id="formHapus" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h2 class="modal-title fs-5" id="modalHapusJudul">Konfirmasi Hapus</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        Yakin ingin menghapus <strong id="modalHapusNama"></strong>? Tindakan ini tidak dapat dibatalkan.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
      </div>
    </form>
  </div>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('modalHapus');
    var modal = new bootstrap.Modal(modalEl);
    document.querySelectorAll('[data-hapus-url]').forEach(function (tombol) {
      tombol.addEventListener('click', function () {
        document.getElementById('formHapus').action = tombol.dataset.hapusUrl;
        document.getElementById('modalHapusNama').textContent = tombol.dataset.hapusNama;
        modal.show();
      });
    });
  });
</script>
