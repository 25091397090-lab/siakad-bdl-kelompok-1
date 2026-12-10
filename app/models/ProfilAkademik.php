<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class ProfilAkademik
{
    /**
     * Ambil daftar semua mahasiswa (dengan pencarian opsional).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function daftarMahasiswa(string $cari = ''): array
    {
        if ($cari !== '') {
            $pola = '%' . $cari . '%';
            return Database::fetchAll(
                'SELECT nim, nama, prodi, angkatan
                 FROM mahasiswa
                 WHERE nim LIKE :nim OR nama LIKE :nama OR prodi LIKE :prodi
                 ORDER BY nim ASC',
                ['nim' => $pola, 'nama' => $pola, 'prodi' => $pola]
            );
        }

        return Database::fetchAll(
            'SELECT nim, nama, prodi, angkatan FROM mahasiswa ORDER BY nim ASC'
        );
    }

    /**
     * Ambil biodata satu mahasiswa berdasarkan NIM.
     *
     * @return array<string, mixed>|null
     */
    public static function cariMahasiswa(string $nim): ?array
    {
        return Database::fetchOne(
            'SELECT nim, nama, prodi, angkatan FROM mahasiswa WHERE nim = :nim',
            ['nim' => $nim]
        );
    }

    /**
     * Ambil daftar semester yang pernah diambil mahasiswa.
     *
     * @return array<int, string>
     */
    public static function daftarSemester(string $nim): array
    {
        $rows = Database::fetchAll(
            'SELECT DISTINCT semester FROM krs WHERE nim = :nim ORDER BY semester DESC',
            ['nim' => $nim]
        );

        return array_column($rows, 'semester');
    }

    /**
     * Daftar mata kuliah yang diambil mahasiswa pada semester tertentu (atau semua semester).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function daftarKrsSemester(string $nim, string $semester = ''): array
    {
        if ($semester !== '') {
            return Database::fetchAll(
                'SELECT k.kode_mk, m.nama_mk, m.sks, k.semester, k.nilai_angka
                 FROM krs k
                 INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
                 WHERE k.nim = :nim AND k.semester = :semester
                 ORDER BY k.kode_mk ASC',
                ['nim' => $nim, 'semester' => $semester]
            );
        }

        return Database::fetchAll(
            'SELECT k.kode_mk, m.nama_mk, m.sks, k.semester, k.nilai_angka
             FROM krs k
             INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
             WHERE k.nim = :nim
             ORDER BY k.semester ASC, k.kode_mk ASC',
            ['nim' => $nim]
        );
    }

    /**
     * Soal 2e: Total SKS yang diambil mahasiswa per semester (filter semester).
     */
    public static function totalSksSemester(string $nim, string $semester): int
    {
        // Soal 2e
        $row = Database::fetchOne(
            'SELECT COALESCE(SUM(m.sks), 0) AS total_sks
             FROM krs k
             INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
             WHERE k.nim = :nim AND k.semester = :semester',
            ['nim' => $nim, 'semester' => $semester]
        );

        return (int) ($row['total_sks'] ?? 0);
    }

    /**
     * Soal 2i: Rata-rata nilai tertimbang SKS = SUM(nilai * sks) / SUM(sks).
     * Nilai NULL tidak ikut dihitung.
     */
    public static function rataRataTertimbang(string $nim, string $semester = ''): ?float
    {
        // Soal 2i
        if ($semester !== '') {
            $row = Database::fetchOne(
                'SELECT ROUND(SUM(k.nilai_angka * m.sks) / NULLIF(SUM(m.sks), 0), 2) AS rata_tertimbang
                 FROM krs k
                 INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
                 WHERE k.nim = :nim AND k.semester = :semester AND k.nilai_angka IS NOT NULL',
                ['nim' => $nim, 'semester' => $semester]
            );
        } else {
            $row = Database::fetchOne(
                'SELECT ROUND(SUM(k.nilai_angka * m.sks) / NULLIF(SUM(m.sks), 0), 2) AS rata_tertimbang
                 FROM krs k
                 INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
                 WHERE k.nim = :nim AND k.nilai_angka IS NOT NULL',
                ['nim' => $nim]
            );
        }

        if ($row === null || $row['rata_tertimbang'] === null) {
            return null;
        }

        return (float) $row['rata_tertimbang'];
    }
}
