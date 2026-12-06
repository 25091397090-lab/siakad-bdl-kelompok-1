<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

/**
 * Seluruh query tabel dosen (CRUD Master Data) + beban mengajar (Soal 2d).
 */
final class Dosen
{
    /**
     * Semua dosen beserta jumlah MK yang diampu (dosen tanpa MK tetap tampil dengan nilai 0).
     *
     * @return array<int, array<string, mixed>>
     */
    public function semua(string $cari): array
    {
        $sql = <<<'SQL'
            SELECT d.nidn, d.nama_dosen, d.email,
                   COUNT(m.kode_mk) AS jumlah_mk,
                   COALESCE(SUM(m.sks), 0) AS total_sks
            FROM dosen d
            LEFT JOIN matakuliah m ON m.nidn = d.nidn
            WHERE (:cari = '' OR d.nidn LIKE :cari_nidn OR d.nama_dosen LIKE :cari_nama OR d.email LIKE :cari_email)
            GROUP BY d.nidn, d.nama_dosen, d.email
            ORDER BY d.nama_dosen ASC
            SQL;

        return Database::fetchAll($sql, $this->filter($cari));
    }

    /**
     * Soal 2d: beban dosen yang mengajar minimal $minimal mata kuliah.
     * Konsep: INNER JOIN + GROUP BY + HAVING (tanpa subquery).
     *
     * @return array<int, array<string, mixed>>
     */
    public function bebanMinimal(string $cari, int $minimal): array
    {
        // Soal 2d
        $sql = <<<'SQL'
            SELECT d.nidn, d.nama_dosen, d.email,
                   COUNT(m.kode_mk) AS jumlah_mk,
                   SUM(m.sks) AS total_sks
            FROM dosen d
            INNER JOIN matakuliah m ON m.nidn = d.nidn
            WHERE (:cari = '' OR d.nidn LIKE :cari_nidn OR d.nama_dosen LIKE :cari_nama OR d.email LIKE :cari_email)
            GROUP BY d.nidn, d.nama_dosen, d.email
            HAVING COUNT(m.kode_mk) >= :minimal
            ORDER BY jumlah_mk DESC, d.nama_dosen ASC
            SQL;

        return Database::fetchAll($sql, $this->filter($cari) + ['minimal' => $minimal]);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function cari(string $nidn): ?array
    {
        return Database::fetchOne(
            'SELECT nidn, nama_dosen, email FROM dosen WHERE nidn = :nidn',
            ['nidn' => $nidn]
        );
    }

    /**
     * NIDN pemilik email tertentu (kolom email bersifat UNIQUE), null bila email belum dipakai.
     */
    public function nidnPemilikEmail(string $email): ?string
    {
        $baris = Database::fetchOne('SELECT nidn FROM dosen WHERE email = :email', ['email' => $email]);

        return $baris === null ? null : (string) $baris['nidn'];
    }

    /**
     * Untuk dropdown dosen pengampu pada form mata kuliah.
     *
     * @return array<int, array<string, mixed>>
     */
    public function pilihan(): array
    {
        return Database::fetchAll('SELECT nidn, nama_dosen FROM dosen ORDER BY nama_dosen ASC');
    }

    /**
     * @param array{nidn: string, nama_dosen: string, email: string} $data
     */
    public function tambah(array $data): int
    {
        return Database::execute(
            'INSERT INTO dosen (nidn, nama_dosen, email) VALUES (:nidn, :nama_dosen, :email)',
            $data
        );
    }

    /**
     * @param array{nama_dosen: string, email: string} $data
     */
    public function ubah(string $nidn, array $data): int
    {
        return Database::execute(
            'UPDATE dosen SET nama_dosen = :nama_dosen, email = :email WHERE nidn = :nidn',
            $data + ['nidn' => $nidn]
        );
    }

    public function hapus(string $nidn): int
    {
        return Database::execute('DELETE FROM dosen WHERE nidn = :nidn', ['nidn' => $nidn]);
    }

    /**
     * Jumlah MK yang diampu dosen (dosen yang masih mengampu MK tidak boleh dihapus).
     */
    public function jumlahMk(string $nidn): int
    {
        $row = Database::fetchOne('SELECT COUNT(*) AS jumlah FROM matakuliah WHERE nidn = :nidn', ['nidn' => $nidn]);

        return (int) ($row['jumlah'] ?? 0);
    }

    /**
     * @return array<string, string>
     */
    private function filter(string $cari): array
    {
        return [
            'cari' => $cari,
            'cari_nidn' => '%' . $cari . '%',
            'cari_nama' => '%' . $cari . '%',
            'cari_email' => '%' . $cari . '%',
        ];
    }
}
