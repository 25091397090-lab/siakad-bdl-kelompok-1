# Bagian Master Data (Anggota 2): CRUD Mahasiswa, Dosen, Mata Kuliah + Soal 2b dan 2d

Bahan untuk laporan PDF (bagian "daftar query per fitur") dan lembar pengujian.

## Halaman dan route

| Halaman | Route | Fitur |
|---------|-------|-------|
| Mahasiswa | `/mahasiswa`, `/mahasiswa/tambah`, `/mahasiswa/{nim}/ubah`, `/mahasiswa/{nim}/hapus` | Daftar + cari + filter prodi + paginasi, tambah, ubah, hapus |
| Dosen | `/dosen`, `/dosen/tambah`, `/dosen/{nidn}/ubah`, `/dosen/{nidn}/hapus` | CRUD + beban mengajar (Soal 2d) |
| Mata Kuliah | `/matakuliah`, `/matakuliah/tambah`, `/matakuliah/{kode_mk}/ubah`, `/matakuliah/{kode_mk}/hapus` | CRUD + dosen pengampu (Soal 2b) |

## Query bertanda soal

**Soal 2b: daftar mata kuliah beserta dosen pengampu** (`Matakuliah::daftarDenganDosen`, `INNER JOIN`)

```sql
SELECT m.kode_mk, m.nama_mk, m.sks, m.nidn, d.nama_dosen
FROM matakuliah m
INNER JOIN dosen d ON d.nidn = m.nidn
ORDER BY m.kode_mk ASC;
```

**Soal 2d: beban mengajar dosen, minimal 2 MK** (`Dosen::bebanMinimal`, `GROUP BY` + `HAVING`)

```sql
SELECT d.nidn, d.nama_dosen, d.email, COUNT(m.kode_mk) AS jumlah_mk, SUM(m.sks) AS total_sks
FROM dosen d
INNER JOIN matakuliah m ON m.nidn = d.nidn
GROUP BY d.nidn, d.nama_dosen, d.email
HAVING COUNT(m.kode_mk) >= 2
ORDER BY jumlah_mk DESC, d.nama_dosen ASC;
```

Pada aplikasi, kata kunci pencarian dan angka minimal masuk lewat parameter bernama (prepared statement). Angka minimal bawaan 2 dan bisa diubah dari halaman Dosen.

## Hasil yang diharapkan pada data awal

- **2b** (`/matakuliah`): 6 baris. IF201 Basis Data (Dr. Hartono, M.Kom.), IF202 Struktur Data (Rina Wulandari, M.T.), IF203 Pemrograman Web (Rina Wulandari, M.T.), IF204 Jaringan Komputer (Bayu Aji, M.Kom.), IF205 Kecerdasan Buatan (Dr. Hartono, M.Kom.), SI201 Analisis dan Perancangan Sistem (Sinta Dewi, M.Si.).
- **2d** (`/dosen?beban=1&minimal=2`): 2 baris. Dr. Hartono, M.Kom. (2 MK, 7 SKS) dan Rina Wulandari, M.T. (2 MK, 7 SKS). Bayu Aji dan Sinta Dewi (masing-masing 1 MK) tidak tampil.

Hasil di atas diperiksa dengan menjalankan query pada salinan data awal di SQLite. Cocokkan lagi di MySQL/Laragon saat mengambil tangkapan layar bukti.

## Aturan bisnis yang diterapkan

- Hapus mahasiswa ditolak jika masih punya data KRS; hapus mata kuliah ditolak jika sudah dipakai di KRS.
- Hapus dosen ditolak jika masih mengampu mata kuliah (aturan 4.7).
- Primary key (NIM, NIDN, kode MK) tidak dapat diubah setelah dibuat; duplikasi (termasuk email dosen yang `UNIQUE`) ditolak dengan pesan jelas.
- Panjang input mengikuti skema: NIM dan NIDN maks 10 digit, nama 60, prodi 40, email 80, kode MK maks 6, SKS 1-6.
- Semua input lewat prepared statement, form POST dilindungi token CSRF, hapus memakai jendela modal konfirmasi.

## Isian untuk docs/lembar-pengujian.md (tempel setelah branch teman di-merge)

| No | Soal | Halaman / Fitur | Hasil yang Tampil |
|----|------|-----------------|-------------------|
| 2 | 2b | Master Data – mata kuliah + dosen pengampu | 6 MK: IF201 Hartono; IF202 Rina; IF203 Rina; IF204 Bayu; IF205 Hartono; SI201 Sinta |
| 4 | 2d | Master Dosen – beban mengajar (≥ 2 MK) | Dr. Hartono 2 MK (7 SKS); Rina Wulandari 2 MK (7 SKS) |

Bukti: simpan tangkapan layar sebagai `docs/bukti/2b-mk-dosen-pengampu.png` dan `docs/bukti/2d-beban-mengajar.png`.
