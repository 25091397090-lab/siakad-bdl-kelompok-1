<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Krs;
use App\Models\ProfilAkademik;

final class KrsController extends Controller
{
    public function index(): void
    {
        $daftarMahasiswa = Krs::daftarMahasiswa();
        $daftarMataKuliah = Krs::daftarMataKuliah();
        $daftarSemester = Krs::daftarSemester();

        if (!in_array('2026/2027 Ganjil', $daftarSemester, true)) {
            array_unshift($daftarSemester, '2026/2027 Ganjil');
        }

        $nimAktif = trim((string) ($_GET['nim'] ?? ($daftarMahasiswa[0]['nim'] ?? '')));
        $semesterAktif = trim((string) ($_GET['semester'] ?? '2026/2027 Ganjil'));

        $mahasiswaAktif = $nimAktif !== '' ? ProfilAkademik::cariMahasiswa($nimAktif) : null;
        $daftarKrs = $mahasiswaAktif !== null ? Krs::daftarKrs($nimAktif, $semesterAktif) : [];
        $totalSks = $mahasiswaAktif !== null ? ProfilAkademik::totalSksSemester($nimAktif, $semesterAktif) : 0;
        $rataTertimbang = $mahasiswaAktif !== null ? ProfilAkademik::rataRataTertimbang($nimAktif, $semesterAktif) : null;

        $kodeSudahDiambil = array_column($daftarKrs, 'kode_mk');

        $this->render('krs/index', [
            'daftarMahasiswa' => $daftarMahasiswa,
            'daftarMataKuliah' => $daftarMataKuliah,
            'daftarSemester' => $daftarSemester,
            'nimAktif' => $nimAktif,
            'semesterAktif' => $semesterAktif,
            'mahasiswaAktif' => $mahasiswaAktif,
            'daftarKrs' => $daftarKrs,
            'totalSks' => $totalSks,
            'rataTertimbang' => $rataTertimbang,
            'kodeSudahDiambil' => $kodeSudahDiambil,
        ], 'Kartu Rencana Studi & Input Nilai');
    }

    public function store(): void
    {
        $this->verifyCsrf();

        $nim = trim((string) ($_POST['nim'] ?? ''));
        $kodeMk = trim((string) ($_POST['kode_mk'] ?? ''));
        $semester = trim((string) ($_POST['semester'] ?? ''));

        $tujuan = '/krs?nim=' . urlencode($nim) . '&semester=' . urlencode($semester);

        if ($nim === '' || $kodeMk === '' || $semester === '') {
            flash('danger', 'Mahasiswa, semester, dan mata kuliah wajib dipilih.');
            $this->redirect($tujuan);
        }

        if (Krs::sudahTerdaftar($nim, $kodeMk, $semester)) {
            flash('warning', 'Mata kuliah tersebut sudah terdaftar pada KRS semester ini.');
            $this->redirect($tujuan);
        }

        Krs::tambah($nim, $kodeMk, $semester);
        flash('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
        $this->redirect($tujuan);
    }

    public function updateNilai(): void
    {
        $this->verifyCsrf();

        $nim = trim((string) ($_POST['nim'] ?? ''));
        $kodeMk = trim((string) ($_POST['kode_mk'] ?? ''));
        $semester = trim((string) ($_POST['semester'] ?? ''));
        $nilaiMentah = trim((string) ($_POST['nilai_angka'] ?? ''));

        $tujuan = '/krs?nim=' . urlencode($nim) . '&semester=' . urlencode($semester);

        if ($nilaiMentah === '') {
            Krs::simpanNilai($nim, $kodeMk, $semester, null);
            flash('info', 'Nilai untuk mata kuliah ' . $kodeMk . ' dikosongkan.');
            $this->redirect($tujuan);
        }

        if (!is_numeric($nilaiMentah)) {
            flash('danger', 'Nilai harus berupa angka antara 0 sampai 100.');
            $this->redirect($tujuan);
        }

        $nilai = (float) $nilaiMentah;
        if ($nilai < 0 || $nilai > 100) {
            flash('danger', 'Rentang nilai angka harus antara 0 sampai 100.');
            $this->redirect($tujuan);
        }

        Krs::simpanNilai($nim, $kodeMk, $semester, $nilai);
        flash('success', 'Nilai mata kuliah ' . $kodeMk . ' berhasil disimpan.');
        $this->redirect($tujuan);
    }

    public function destroy(): void
    {
        $this->verifyCsrf();

        $nim = trim((string) ($_POST['nim'] ?? ''));
        $kodeMk = trim((string) ($_POST['kode_mk'] ?? ''));
        $semester = trim((string) ($_POST['semester'] ?? ''));

        $tujuan = '/krs?nim=' . urlencode($nim) . '&semester=' . urlencode($semester);

        Krs::hapus($nim, $kodeMk, $semester);
        flash('success', 'Mata kuliah ' . $kodeMk . ' berhasil dihapus dari KRS.');
        $this->redirect($tujuan);
    }
}
