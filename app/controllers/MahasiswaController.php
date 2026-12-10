<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Config;
use App\Core\Controller;
use App\Core\Paginator;
use App\Models\Mahasiswa;
use PDOException;

/**
 * CRUD Master Data Mahasiswa (pola halaman: daftar -> form -> validasi -> simpan -> notifikasi).
 */
final class MahasiswaController extends Controller
{
    private Mahasiswa $mahasiswa;

    public function __construct()
    {
        $this->mahasiswa = new Mahasiswa();
    }

    public function index(): void
    {
        $cari = trim((string) ($_GET['cari'] ?? ''));
        $prodi = trim((string) ($_GET['prodi'] ?? ''));

        $paginator = Paginator::fromRequest($this->mahasiswa->hitung($cari, $prodi));
        $daftar = $this->mahasiswa->daftar($cari, $prodi, $paginator->perPage, $paginator->offset());

        $this->render('master/mahasiswa/index', [
            'daftar' => $daftar,
            'paginator' => $paginator,
            'cari' => $cari,
            'prodi' => $prodi,
            'daftarProdi' => $this->mahasiswa->daftarProdi(),
        ], 'Mahasiswa');
    }

    public function tambah(): void
    {
        $this->formulir(['nim' => '', 'nama' => '', 'prodi' => '', 'angkatan' => ''], [], true);
    }

    public function simpan(): void
    {
        $this->verifyCsrf();
        [$data, $galat] = $this->validasi($_POST, true);

        if ($galat === [] && $this->mahasiswa->cari($data['nim']) !== null) {
            $galat['nim'] = 'NIM ' . $data['nim'] . ' sudah terdaftar.';
        }

        if ($galat !== []) {
            $this->formulir($data, $galat, true);

            return;
        }

        try {
            $this->mahasiswa->tambah($data);
        } catch (PDOException $e) {
            flash('danger', $this->pesanGalat($e, 'Mahasiswa gagal ditambahkan.'));
            $this->formulir($data, [], true);

            return;
        }

        flash('success', 'Mahasiswa ' . $data['nama'] . ' berhasil ditambahkan.');
        $this->redirect('/mahasiswa');
    }

    public function ubah(string $nim): void
    {
        $mhs = $this->mahasiswa->cari($nim);
        if ($mhs === null) {
            (new ErrorController())->notFound();

            return;
        }

        $this->formulir($mhs, [], false);
    }

    public function perbarui(string $nim): void
    {
        $this->verifyCsrf();

        if ($this->mahasiswa->cari($nim) === null) {
            (new ErrorController())->notFound();

            return;
        }

        [$data, $galat] = $this->validasi($_POST + ['nim' => $nim], false);
        $data['nim'] = $nim;

        if ($galat !== []) {
            $this->formulir($data, $galat, false);

            return;
        }

        try {
            $this->mahasiswa->ubah($nim, [
                'nama' => $data['nama'],
                'prodi' => $data['prodi'],
                'angkatan' => $data['angkatan'],
            ]);
        } catch (PDOException $e) {
            flash('danger', $this->pesanGalat($e, 'Data mahasiswa gagal diperbarui.'));
            $this->formulir($data, [], false);

            return;
        }

        flash('success', 'Data mahasiswa ' . $data['nama'] . ' berhasil diperbarui.');
        $this->redirect('/mahasiswa');
    }

    public function hapus(string $nim): void
    {
        $this->verifyCsrf();

        $mhs = $this->mahasiswa->cari($nim);
        if ($mhs === null) {
            flash('warning', 'Mahasiswa tidak ditemukan atau sudah dihapus.');
            $this->redirect('/mahasiswa');
        }

        $jumlahKrs = $this->mahasiswa->jumlahKrs($nim);
        if ($jumlahKrs > 0) {
            flash(
                'danger',
                'Mahasiswa ' . $mhs['nama'] . ' tidak dapat dihapus karena masih memiliki ' . $jumlahKrs . ' data KRS.'
            );
            $this->redirect('/mahasiswa');
        }

        try {
            $this->mahasiswa->hapus($nim);
            flash('success', 'Mahasiswa ' . $mhs['nama'] . ' berhasil dihapus.');
        } catch (PDOException $e) {
            flash('danger', $this->pesanGalat($e, 'Mahasiswa tidak dapat dihapus karena masih dipakai data lain.'));
        }

        $this->redirect('/mahasiswa');
    }

    /**
     * @param array<string, mixed> $data
     * @param array<string, string> $galat
     */
    private function formulir(array $data, array $galat, bool $baru): void
    {
        $this->render('master/mahasiswa/form', [
            'isian' => $data,
            'galat' => $galat,
            'baru' => $baru,
            'daftarProdi' => $this->mahasiswa->daftarProdi(),
        ], $baru ? 'Tambah Mahasiswa' : 'Ubah Mahasiswa');
    }

    /**
     * @param array<string, mixed> $input
     * @return array{0: array{nim: string, nama: string, prodi: string, angkatan: int|string}, 1: array<string, string>}
     */
    private function validasi(array $input, bool $baru): array
    {
        $nim = trim((string) ($input['nim'] ?? ''));
        $nama = trim((string) ($input['nama'] ?? ''));
        $prodi = trim((string) ($input['prodi'] ?? ''));
        $angkatanMentah = trim((string) ($input['angkatan'] ?? ''));
        $galat = [];

        if ($baru && preg_match('/^[0-9]{5,10}$/', $nim) !== 1) {
            $galat['nim'] = 'NIM wajib diisi, hanya angka (5-10 digit).';
        }
        if (mb_strlen($nama) < 3 || mb_strlen($nama) > 60) {
            $galat['nama'] = 'Nama wajib diisi (3-60 karakter).';
        }
        if (mb_strlen($prodi) < 2 || mb_strlen($prodi) > 40) {
            $galat['prodi'] = 'Program studi wajib diisi (2-40 karakter).';
        }

        $tahunMaks = (int) substr(TANGGAL_ACUAN, 0, 4) + 1;
        $angkatan = filter_var($angkatanMentah, FILTER_VALIDATE_INT);
        if ($angkatan === false || $angkatan < 2000 || $angkatan > $tahunMaks) {
            $galat['angkatan'] = 'Angkatan wajib diisi, berupa tahun 2000-' . $tahunMaks . '.';
        }

        return [
            ['nim' => $nim, 'nama' => $nama, 'prodi' => $prodi, 'angkatan' => $angkatan === false ? $angkatanMentah : $angkatan],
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
