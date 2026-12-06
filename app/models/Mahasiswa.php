<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Seluruh query tabel mahasiswa (CRUD Master Data).
 * Semua input pengguna lewat prepared statement, tanpa subquery.
 */
final class Mahasiswa
{
    public function hitung(string $cari, string $prodi): int
    {
        $sql = <<<'SQL'
            SELECT COUNT(*) AS total
            FROM mahasiswa
            WHERE (:cari = '' OR nim LIKE :cari_nim OR nama LIKE :cari_nama)
              AND (:prodi = '' OR prodi = :prodi_cocok)
            SQL;

        $row = Database::fetchOne($sql, $this->filter($cari, $prodi));

        return (int) ($row['total'] ?? 0);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function daftar(string $cari, string $prodi, int $limit, int $offset): array
    {
        $sql = <<<'SQL'
            SELECT nim, nama, prodi, angkatan
            FROM mahasiswa
            WHERE (:cari = '' OR nim LIKE :cari_nim OR nama LIKE :cari_nama)
              AND (:prodi = '' OR prodi = :prodi_cocok)
            ORDER BY angkatan DESC, nim ASC
            LIMIT :limit OFFSET :offset
            SQL;

        return Database::fetchAll($sql, $this->filter($cari, $prodi) + ['limit' => $limit, 'offset' => $offset]);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function cari(string $nim): ?array
    {
        return Database::fetchOne(
            'SELECT nim, nama, prodi, angkatan FROM mahasiswa WHERE nim = :nim',
            ['nim' => $nim]
        );
    }

    /**
     * @return array<int, string>
     */
    public function daftarProdi(): array
    {
        $rows = Database::fetchAll('SELECT DISTINCT prodi FROM mahasiswa ORDER BY prodi ASC');

        return array_map(static fn (array $r): string => (string) $r['prodi'], $rows);
    }

    /**
     * @param array{nim: string, nama: string, prodi: string, angkatan: int} $data
     */
    public function tambah(array $data): int
    {
        return Database::execute(
            'INSERT INTO mahasiswa (nim, nama, prodi, angkatan) VALUES (:nim, :nama, :prodi, :angkatan)',
            $data
        );
    }

    /**
     * @param array{nama: string, prodi: string, angkatan: int} $data
     */
    public function ubah(string $nim, array $data): int
    {
        return Database::execute(
            'UPDATE mahasiswa SET nama = :nama, prodi = :prodi, angkatan = :angkatan WHERE nim = :nim',
            $data + ['nim' => $nim]
        );
    }

    public function hapus(string $nim): int
    {
        return Database::execute('DELETE FROM mahasiswa WHERE nim = :nim', ['nim' => $nim]);
    }

    /**
     * Jumlah baris KRS milik mahasiswa (untuk menolak hapus sebelum kena foreign key).
     */
    public function jumlahKrs(string $nim): int
    {
        $row = Database::fetchOne('SELECT COUNT(*) AS jumlah FROM krs WHERE nim = :nim', ['nim' => $nim]);

        return (int) ($row['jumlah'] ?? 0);
    }

    /**
     * @return array<string, string>
     */
    private function filter(string $cari, string $prodi): array
    {
        return [
            'cari' => $cari,
            'cari_nim' => '%' . $cari . '%',
            'cari_nama' => '%' . $cari . '%',
            'prodi' => $prodi,
            'prodi_cocok' => $prodi,
        ];
    }
}
