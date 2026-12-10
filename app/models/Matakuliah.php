<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Seluruh query tabel matakuliah (CRUD Master Data) + daftar MK beserta dosen pengampu (Soal 2b).
 */
final class Matakuliah
{
    public function hitung(string $cari, string $nidn): int
    {
        $sql = <<<'SQL'
            SELECT COUNT(*) AS total
            FROM matakuliah m
            INNER JOIN dosen d ON d.nidn = m.nidn
            WHERE (:cari = '' OR m.kode_mk LIKE :cari_kode OR m.nama_mk LIKE :cari_nama OR d.nama_dosen LIKE :cari_dosen)
              AND (:nidn = '' OR m.nidn = :nidn_cocok)
            SQL;

        $row = Database::fetchOne($sql, $this->filter($cari, $nidn));

        return (int) ($row['total'] ?? 0);
    }

    /**
     * Soal 2b: daftar mata kuliah beserta dosen pengampunya (INNER JOIN).
     *
     * @return array<int, array<string, mixed>>
     */
    public function daftarDenganDosen(string $cari, string $nidn, int $limit, int $offset): array
    {
        // Soal 2b
        $sql = <<<'SQL'
            SELECT m.kode_mk, m.nama_mk, m.sks, m.nidn, d.nama_dosen
            FROM matakuliah m
            INNER JOIN dosen d ON d.nidn = m.nidn
            WHERE (:cari = '' OR m.kode_mk LIKE :cari_kode OR m.nama_mk LIKE :cari_nama OR d.nama_dosen LIKE :cari_dosen)
              AND (:nidn = '' OR m.nidn = :nidn_cocok)
            ORDER BY m.kode_mk ASC
            LIMIT :limit OFFSET :offset
            SQL;

        return Database::fetchAll($sql, $this->filter($cari, $nidn) + ['limit' => $limit, 'offset' => $offset]);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function cari(string $kodeMk): ?array
    {
        return Database::fetchOne(
            'SELECT kode_mk, nama_mk, sks, nidn FROM matakuliah WHERE kode_mk = :kode_mk',
            ['kode_mk' => $kodeMk]
        );
    }

    /**
     * @param array{kode_mk: string, nama_mk: string, sks: int, nidn: string} $data
     */
    public function tambah(array $data): int
    {
        return Database::execute(
            'INSERT INTO matakuliah (kode_mk, nama_mk, sks, nidn) VALUES (:kode_mk, :nama_mk, :sks, :nidn)',
            $data
        );
    }

    /**
     * @param array{nama_mk: string, sks: int, nidn: string} $data
     */
    public function ubah(string $kodeMk, array $data): int
    {
        return Database::execute(
            'UPDATE matakuliah SET nama_mk = :nama_mk, sks = :sks, nidn = :nidn WHERE kode_mk = :kode_mk',
            $data + ['kode_mk' => $kodeMk]
        );
    }

    public function hapus(string $kodeMk): int
    {
        return Database::execute('DELETE FROM matakuliah WHERE kode_mk = :kode_mk', ['kode_mk' => $kodeMk]);
    }

    /**
     * Jumlah baris KRS yang memakai MK ini (MK yang sudah diambil mahasiswa tidak boleh dihapus).
     */
    public function jumlahKrs(string $kodeMk): int
    {
        $row = Database::fetchOne('SELECT COUNT(*) AS jumlah FROM krs WHERE kode_mk = :kode_mk', ['kode_mk' => $kodeMk]);

        return (int) ($row['jumlah'] ?? 0);
    }

    /**
     * @return array<string, string>
     */
    private function filter(string $cari, string $nidn): array
    {
        return [
            'cari' => $cari,
            'cari_kode' => '%' . $cari . '%',
            'cari_nama' => '%' . $cari . '%',
            'cari_dosen' => '%' . $cari . '%',
            'nidn' => $nidn,
            'nidn_cocok' => $nidn,
        ];
    }
}
