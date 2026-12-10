<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Config;
use App\Core\Controller;
use App\Core\Paginator;
use App\Models\Dosen;
use PDOException;

/**
 * CRUD Master Data Dosen + beban mengajar (Soal 2d).
 */
final class DosenController extends Controller
{
    private const MINIMAL_MK_BAWAAN = 2;

    private Dosen $dosen;

    public function __construct()
    {
        $this->dosen = new Dosen();
    }

    public function index(): void
    {
        $cari = trim((string) ($_GET['cari'] ?? ''));
        $modeBeban = ($_GET['beban'] ?? '') === '1';
        $minimal = $this->minimalMk();

        // Jumlah dosen kecil, jadi hasil agregasi (GROUP BY/HAVING) dipaginasi di sisi aplikasi
        // agar tidak perlu subquery untuk menghitung total baris.
        $semua = $modeBeban ? $this->dosen->bebanMinimal($cari, $minimal) : $this->dosen->semua($cari);

        $paginator = Paginator::fromRequest(count($semua));
        $daftar = array_slice($semua, $paginator->offset(), $paginator->perPage);

        $this->render('master/dosen/index', [
            'daftar' => $daftar,
            'paginator' => $paginator,
            'cari' => $cari,
            'modeBeban' => $modeBeban,
            'minimal' => $minimal,
        ], 'Dosen');
    }

    public function tambah(): void
    {
        $this->formulir(['nidn' => '', 'nama_dosen' => '', 'email' => ''], [], true);
    }

    public function simpan(): void
    {
        $this->verifyCsrf();
        [$data, $galat] = $this->validasi($_POST, true);

        if ($galat === [] && $this->dosen->cari($data['nidn']) !== null) {
            $galat['nidn'] = 'NIDN ' . $data['nidn'] . ' sudah terdaftar.';
        }
        if (!isset($galat['email']) && $data['email'] !== '' && $this->dosen->nidnPemilikEmail($data['email']) !== null) {
            $galat['email'] = 'Email ' . $data['email'] . ' sudah dipakai dosen lain.';
        }

        if ($galat !== []) {
            $this->formulir($data, $galat, true);

            return;
        }

        try {
            $this->dosen->tambah($data);
        } catch (PDOException $e) {
            flash('danger', $this->pesanGalat($e, 'Dosen gagal ditambahkan.'));
            $this->formulir($data, [], true);

            return;
        }

        flash('success', 'Dosen ' . $data['nama_dosen'] . ' berhasil ditambahkan.');
        $this->redirect('/dosen');
    }

    public function ubah(string $nidn): void
    {
        $dosen = $this->dosen->cari($nidn);
        if ($dosen === null) {
            (new ErrorController())->notFound();

            return;
        }

        $this->formulir($dosen, [], false);
    }

    public function perbarui(string $nidn): void
    {
        $this->verifyCsrf();

        if ($this->dosen->cari($nidn) === null) {
            (new ErrorController())->notFound();

            return;
        }

        [$data, $galat] = $this->validasi($_POST + ['nidn' => $nidn], false);
        $data['nidn'] = $nidn;

        if (!isset($galat['email'])) {
            $pemilik = $this->dosen->nidnPemilikEmail($data['email']);
            if ($pemilik !== null && $pemilik !== $nidn) {
                $galat['email'] = 'Email ' . $data['email'] . ' sudah dipakai dosen lain.';
            }
        }

        if ($galat !== []) {
            $this->formulir($data, $galat, false);

            return;
        }

        try {
            $this->dosen->ubah($nidn, ['nama_dosen' => $data['nama_dosen'], 'email' => $data['email']]);
        } catch (PDOException $e) {
            flash('danger', $this->pesanGalat($e, 'Data dosen gagal diperbarui.'));
            $this->formulir($data, [], false);

            return;
        }

        flash('success', 'Data dosen ' . $data['nama_dosen'] . ' berhasil diperbarui.');
        $this->redirect('/dosen');
    }

    public function hapus(string $nidn): void
    {
        $this->verifyCsrf();

        $dosen = $this->dosen->cari($nidn);
        if ($dosen === null) {
            flash('warning', 'Dosen tidak ditemukan atau sudah dihapus.');
            $this->redirect('/dosen');
        }

        $jumlahMk = $this->dosen->jumlahMk($nidn);
        if ($jumlahMk > 0) {
            flash(
                'danger',
                'Dosen ' . $dosen['nama_dosen'] . ' tidak dapat dihapus karena masih mengampu ' . $jumlahMk . ' mata kuliah.'
            );
            $this->redirect('/dosen');
        }

        try {
            $this->dosen->hapus($nidn);
            flash('success', 'Dosen ' . $dosen['nama_dosen'] . ' berhasil dihapus.');
        } catch (PDOException $e) {
            flash('danger', $this->pesanGalat($e, 'Dosen tidak dapat dihapus karena masih dipakai data lain.'));
        }

        $this->redirect('/dosen');
    }

    private function minimalMk(): int
    {
        $nilai = filter_var($_GET['minimal'] ?? self::MINIMAL_MK_BAWAAN, FILTER_VALIDATE_INT);

        return $nilai === false ? self::MINIMAL_MK_BAWAAN : min(max($nilai, 1), 20);
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, string> $galat
     */
    private function formulir(array $data, array $galat, bool $baru): void
    {
        $this->render('master/dosen/form', [
            'isian' => $data,
            'galat' => $galat,
            'baru' => $baru,
        ], $baru ? 'Tambah Dosen' : 'Ubah Dosen');
    }

    /**
     * @param array<string, mixed> $input
     * @return array{0: array{nidn: string, nama_dosen: string, email: string}, 1: array<string, string>}
     */
    private function validasi(array $input, bool $baru): array
    {
        $nidn = trim((string) ($input['nidn'] ?? ''));
        $nama = trim((string) ($input['nama_dosen'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $galat = [];

        if ($baru && preg_match('/^[0-9]{5,10}$/', $nidn) !== 1) {
            $galat['nidn'] = 'NIDN wajib diisi, hanya angka (5-10 digit).';
        }
        if (mb_strlen($nama) < 3 || mb_strlen($nama) > 60) {
            $galat['nama_dosen'] = 'Nama dosen wajib diisi (3-60 karakter).';
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 80) {
            $galat['email'] = 'Email wajib diisi dengan format yang benar.';
        }

        return [['nidn' => $nidn, 'nama_dosen' => $nama, 'email' => $email], $galat];
    }

    private function pesanGalat(PDOException $e, string $umum): string
    {
        if ((string) $e->getCode() === '23000') {
            return $umum . ' Data berkaitan dengan data lain atau sudah ada.';
        }

        return Config::get('app.debug', false) ? $umum . ' (' . $e->getMessage() . ')' : $umum;
    }
}
