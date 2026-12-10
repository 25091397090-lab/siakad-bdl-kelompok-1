# Lembar Pengujian SiAkad

Diuji pada data awal dengan tanggal acuan **13 November 2026**.
Isi kolom *Hasil yang Tampil* dan *Sesuai?* setelah fitur selesai;
lampirkan tangkapan layar di folder `docs/bukti/`.

| No | Soal | Halaman / Fitur | Hasil yang Tampil | Sesuai? | Bukti |
|----|------|-----------------|-------------------|---------|-------|
| 1 | 2a | Dashboard – grafik mahasiswa per prodi | Informatika 6, Sistem Informasi 3 (total 9 mahasiswa) | ☑ Ya ☐ Tidak | `docs/bukti/2a-dashboard-prodi.png` |
| 2 | 2b | Master Data – mata kuliah + dosen pengampu | 6 MK: IF201 Hartono; IF202 Rina; IF203 Rina; IF204 Bayu; IF205 Hartono; SI201 Sinta | ☑ Ya ☐ Tidak | `docs/bukti/2b-mk-dosen-pengampu.png` |
| 3 | 2c | Statistik – rata-rata nilai per MK | IF201 72.67; IF202 68.75; IF203 78.00; IF204 88.00; IF205 90.00; SI201 76.50 | ☑ Ya ☐ Tidak | `docs/bukti/2c-rata-rata.png`; detail di `docs/statistik-mk.md` |
| 4 | 2d | Master Dosen – beban mengajar (≥ 2 MK) | 2 dosen: Dr. Hartono 2 MK/7 SKS; Rina Wulandari 2 MK/7 SKS | ☑ Ya ☐ Tidak | `docs/bukti/2d-beban-mengajar.png` |
| 5 | 2e | KRS/Profil – total SKS per semester | Bella Safitri 2026/2027 Ganjil: 3 MK, total 10 SKS (IF201 3 + IF202 4 + IF203 3) | ☑ Ya ☐ Tidak | `docs/bukti/2e-total-sks.png` |
| 6 | 2f | Statistik – peserta MK + filter angkatan | 14 baris pada 2026/2027 Ganjil; filter IF201 → 5, angkatan 2025 → 3, IF201 + 2024 → 3, IF205 → kosong | ☑ Ya ☐ Tidak | `docs/bukti/2f-peserta-if201-angkatan-2024.png`; detail di `docs/statistik-mk.md` |
| 7 | 2g | Statistik – nilai tertinggi/terendah/jumlah peserta | IF201 5/92/45; IF202 3/81/50; IF203 3/87/68; IF204 1/88/88; IF205 0/–/–; SI201 2/83/70 | ☑ Ya ☐ Tidak | `docs/bukti/2g-nilai-tertinggi-terendah.png`; detail di `docs/statistik-mk.md` |
| 8 | 2h | Statistik – MK tanpa peserta | 2026/2027 Ganjil: IF205 (baris abu-abu) | ☑ Ya ☐ Tidak | `docs/bukti/2h-mk-tanpa-peserta.png`; detail di `docs/statistik-mk.md` |
| 9 | 2i | Profil – rata-rata tertimbang | Bella Safitri 2026/2027 Ganjil: 86.10 ((92×3 + 81×4 + 87×3) / 10) | ☑ Ya ☐ Tidak | `docs/bukti/2i-rata-tertimbang.png` |
| 10 | 2j | Statistik – jumlah tidak lulus (< 55) | IF201 = 2; IF202 = 1; IF203, IF204, IF205, SI201 = 0; batas 70 → IF203 = 1 | ☑ Ya ☐ Tidak | `docs/bukti/2j-tidak-lulus.png`; detail di `docs/statistik-mk.md` |
