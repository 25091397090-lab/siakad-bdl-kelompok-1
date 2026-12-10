<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Config;
use App\Core\Controller;
use App\Core\Paginator;
use App\Models\Dosen;
use App\Models\Matakuliah;
use PDOException;

/**
 * CRUD Master Data Mata Kuliah; halaman daftar menampilkan dosen pengampu (Soal 2b).
 */
final class MatakuliahController extends Controller
{
    private Dosen $dosen;
    private Matakuliah $matakuliah;

    public function __construct()
    {
        $this->dosen = new Dosen();
        $this->matakuliah = new Matakuliah();
    }

    public function index(): void
    {
        $cari = trim((string) ($_GET['cari'] ?? ''));
        $nidn = trim((string) ($_GET['nidn'] ?? ''));

        $paginator = Paginator::fromRequest($this->matakuliah->hitung($cari, $nidn));
        $daftar = $this->matakuliah->daftarDenganDosen($cari, $nidn, $paginator->perPage, $paginator->offset());

        $this->render('master/matakuliah/index', [
            'daftar' => $daftar,
            'paginator' => $paginator,
            'cari' => $cari,
            'nidn' => $nidn,
            'pilihanDosen' => $this->dosen->pilihan(),
        ], 'Mata Kuliah');
    }

    public function tambah(): void
    {
        $this->formulir(['kode_mk' => '', 'nama_mk' => '', 'sks' => '', 'nidn' => ''], [], true);
    }

    public function simpan(): void
    {
        $this->verifyCsrf();
        [$data, $galat] = $this->validasi($_POST, true);

        if ($galat === [] && $this->matakuliah->cari($data['kode_mk']) !== null) {
            $galat['kode_mk'] = 'Kode MK ' . $data['kode_mk'] . ' sudah terdaftar.';
        }

        if ($galat !== []) {
            $this->formulir($data, $galat, true);

            return;
        }

        try {
            $this->matakuliah->tambah($data);
        } catch (PDOException $e) {
            flash('danger', $this->pesanGalat($e, 'Mata kuliah gagal ditambahkan.'));
            $this->formulir($data, [], true);

            return;
        }

        flash('success', 'Mata kuliah ' . $data['nama_mk'] . ' berhasil ditambahkan.');
        $this->redirect('/matakuliah');
    }

    public function ubah(string $kodeMk): void
    {
        $mk = $this->matakuliah->cari($kodeMk);
        if ($mk === null) {
            (new ErrorController())->notFound();

            return;
        }

        $this->formulir($mk, [], false);
    }

    public function perbarui(string $kodeMk): void
    {
        $this->verifyCsrf();

        if ($this->matakuliah->cari($kodeMk) === null) {
            (new ErrorController())->notFound();

            return;
        }

        [$data, $galat] = $this->validasi($_POST + ['kode_mk' => $kodeMk], false);
        $data['kode_mk'] = $kodeMk;

        if ($galat !== []) {
            $this->formulir($data, $galat, false);

            return;
        }

        try {
            $this->matakuliah->ubah($kodeMk, [
                'nama_mk' => $data['nama_mk'],
                'sks' => $data['sks'],
                'nidn' => $data['nidn'],
            ]);
        } catch (PDOException $e) {
            flash('danger', $this->pesanGalat($e, 'Data mata kuliah gagal diperbarui.'));
            $this->formulir($data, [], false);

            return;
        }

        flash('success', 'Data mata kuliah ' . $data['nama_mk'] . ' berhasil diperbarui.');
        $this->redirect('/matakuliah');
    }

    public function hapus(string $kodeMk): void
    {
        $this->verifyCsrf();

        $mk = $this->matakuliah->cari($kodeMk);
        if ($mk === null) {
            flash('warning', 'Mata kuliah tidak ditemukan atau sudah dihapus.');
            $this->redirect('/matakuliah');
        }

        $jumlahKrs = $this->matakuliah->jumlahKrs($kodeMk);
        if ($jumlahKrs > 0) {
            flash(
                'danger',
                'Mata kuliah ' . $mk['nama_mk'] . ' tidak dapat dihapus karena sudah diambil di ' . $jumlahKrs . ' data KRS.'
            );
            $this->redirect('/matakuliah');
        }

        try {
            $this->matakuliah->hapus($kodeMk);
            flash('success', 'Mata kuliah ' . $mk['nama_mk'] . ' berhasil dihapus.');
        } catch (PDOException $e) {
            flash('danger', $this->pesanGalat($e, 'Mata kuliah tidak dapat dihapus karena masih dipakai data lain.'));
        }

        $this->redirect('/matakuliah');
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, string> $galat
     */
    private function formulir(array $data, array $galat, bool $baru): void
    {
        $this->render('master/matakuliah/form', [
            'isian' => $data,
            'galat' => $galat,
            'baru' => $baru,
            'pilihanDosen' => $this->dosen->pilihan(),
        ], $baru ? 'Tambah Mata Kuliah' : 'Ubah Mata Kuliah');
    }

    /**
     * @param array<string, mixed> $input
     * @return array{0: array{kode_mk: string, nama_mk: string, sks: int|string, nidn: string}, 1: array<string, string>}
     */
    private function validasi(array $input, bool $baru): array
    {
        $kode = strtoupper(trim((string) ($input['kode_mk'] ?? '')));
        $nama = trim((string) ($input['nama_mk'] ?? ''));
        $sksMentah = trim((string) ($input['sks'] ?? ''));
        $nidn = trim((string) ($input['nidn'] ?? ''));
        $galat = [];

        if ($baru && preg_match('/^[A-Z0-9]{3,6}$/', $kode) !== 1) {
            $galat['kode_mk'] = 'Kode MK wajib diisi, huruf/angka tanpa spasi (3-6 karakter), contoh IF201.';
        }
        if (mb_strlen($nama) < 3 || mb_strlen($nama) > 60) {
            $galat['nama_mk'] = 'Nama mata kuliah wajib diisi (3-60 karakter).';
        }

        $sks = filter_var($sksMentah, FILTER_VALIDATE_INT);
        if ($sks === false || $sks < 1 || $sks > 6) {
            $galat['sks'] = 'SKS wajib diisi, angka 1-6.';
        }

        if ($nidn === '') {
            $galat['nidn'] = 'Dosen pengampu wajib dipilih.';
        } elseif ($this->dosen->cari($nidn) === null) {
            $galat['nidn'] = 'Dosen pengampu tidak ditemukan.';
        }

        return [
            ['kode_mk' => $kode, 'nama_mk' => $nama, 'sks' => $sks === false ? $sksMentah : $sks, 'nidn' => $nidn],
            $galat,
        ];
    }

    private function pesanGalat(PDOException $e, string $umum): string
    {
        if ((string) $e->getCode() === '23000') {
            return $umum . ' Data berkaitan dengan data lain atau sudah ada.';
        }

        return Config::get('app.debug', false) ? $umum . ' (' . $e->getMessage() . ')' : $umum;
    }
}
