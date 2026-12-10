<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Krs
{
    /**
     * Ambil daftar seluruh mahasiswa untuk dropdown pilihan KRS.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function daftarMahasiswa(): array
    {
        return Database::fetchAll(
            'SELECT nim, nama, prodi, angkatan FROM mahasiswa ORDER BY nim ASC'
        );
    }

    /**
     * Ambil daftar seluruh mata kuliah beserta dosen pengampu.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function daftarMataKuliah(): array
    {
        return Database::fetchAll(
            'SELECT m.kode_mk, m.nama_mk, m.sks, d.nama_dosen
             FROM matakuliah m
             INNER JOIN dosen d ON m.nidn = d.nidn
             ORDER BY m.kode_mk ASC'
        );
    }

    /**
     * Ambil daftar semester unik yang tercatat di tabel KRS.
     *
     * @return array<int, string>
     */
    public static function daftarSemester(): array
    {
        $rows = Database::fetchAll(
            'SELECT DISTINCT semester FROM krs ORDER BY semester DESC'
        );

        return array_column($rows, 'semester');
    }

    /**
     * Ambil daftar KRS milik satu mahasiswa pada semester tertentu.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function daftarKrs(string $nim, string $semester): array
    {
        return Database::fetchAll(
            'SELECT k.nim, k.kode_mk, m.nama_mk, m.sks, d.nama_dosen, k.semester, k.nilai_angka
             FROM krs k
             INNER JOIN matakuliah m ON k.kode_mk = m.kode_mk
             INNER JOIN dosen d ON m.nidn = d.nidn
             WHERE k.nim = :nim AND k.semester = :semester
             ORDER BY k.kode_mk ASC',
            ['nim' => $nim, 'semester' => $semester]
        );
    }

    /**
     * Cek apakah kombinasi (nim, kode_mk, semester) sudah terdaftar di KRS.
     */
    public static function sudahTerdaftar(string $nim, string $kodeMk, string $semester): bool
    {
        $row = Database::fetchOne(
            'SELECT 1 AS ada
             FROM krs
             WHERE nim = :nim AND kode_mk = :kode_mk AND semester = :semester',
            ['nim' => $nim, 'kode_mk' => $kodeMk, 'semester' => $semester]
        );

        return $row !== null;
    }

    /**
     * Tambah baris KRS baru (nilai awal NULL).
     */
    public static function tambah(string $nim, string $kodeMk, string $semester): int
    {
        return Database::execute(
            'INSERT INTO krs (nim, kode_mk, semester, nilai_angka)
             VALUES (:nim, :kode_mk, :semester, NULL)',
            [
                'nim' => $nim,
                'kode_mk' => $kodeMk,
                'semester' => $semester,
            ]
        );
    }

    /**
     * Simpan atau perbarui nilai angka mahasiswa pada mata kuliah tertentu.
     */
    public static function simpanNilai(string $nim, string $kodeMk, string $semester, ?float $nilai): int
    {
        return Database::execute(
            'UPDATE krs
             SET nilai_angka = :nilai
             WHERE nim = :nim AND kode_mk = :kode_mk AND semester = :semester',
            [
                'nilai' => $nilai,
                'nim' => $nim,
                'kode_mk' => $kodeMk,
                'semester' => $semester,
            ]
        );
    }

    /**
     * Hapus mata kuliah dari KRS mahasiswa pada semester tertentu.
     */
    public static function hapus(string $nim, string $kodeMk, string $semester): int
    {
        return Database::execute(
            'DELETE FROM krs
             WHERE nim = :nim AND kode_mk = :kode_mk AND semester = :semester',
            [
                'nim' => $nim,
                'kode_mk' => $kodeMk,
                'semester' => $semester,
            ]
        );
    }
}
