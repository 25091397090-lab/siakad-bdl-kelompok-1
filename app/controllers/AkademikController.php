<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\ProfilAkademik;

final class AkademikController extends Controller
{
    public function index(): void
    {
        $cari = trim((string) ($_GET['cari'] ?? ''));
        $daftarMahasiswa = ProfilAkademik::daftarMahasiswa($cari);

        $this->render('akademik/index', [
            'daftarMahasiswa' => $daftarMahasiswa,
            'cari' => $cari,
        ], 'Profil & Transkrip Mahasiswa');
    }

    public function show(string $nim): void
    {
        $mahasiswa = ProfilAkademik::cariMahasiswa($nim);
        if ($mahasiswa === null) {
            flash('danger', 'Data mahasiswa tidak ditemukan.');
            $this->redirect('/akademik/mahasiswa');
        }

        $daftarSemester = ProfilAkademik::daftarSemester($nim);
        $semesterAktif = trim((string) ($_GET['semester'] ?? ($daftarSemester[0] ?? '2026/2027 Ganjil')));

        $daftarMk = ProfilAkademik::daftarKrsSemester($nim, $semesterAktif);
        $totalSks = ProfilAkademik::totalSksSemester($nim, $semesterAktif);
        $rataTertimbang = ProfilAkademik::rataRataTertimbang($nim, $semesterAktif);

        $this->render('akademik/profil', [
            'mahasiswa' => $mahasiswa,
            'daftarSemester' => $daftarSemester,
            'semesterAktif' => $semesterAktif,
            'daftarMk' => $daftarMk,
            'totalSks' => $totalSks,
            'rataTertimbang' => $rataTertimbang,
        ], 'Profil Akademik - ' . $mahasiswa['nama']);
    }

    public function transkrip(string $nim): void
    {
        $mahasiswa = ProfilAkademik::cariMahasiswa($nim);
        if ($mahasiswa === null) {
            flash('danger', 'Data mahasiswa tidak ditemukan.');
            $this->redirect('/akademik/mahasiswa');
        }

        $daftarMk = ProfilAkademik::daftarKrsSemester($nim);
        $totalSks = array_sum(array_map(static fn(array $r): int => (int) $r['sks'], $daftarMk));
        $rataTertimbang = ProfilAkademik::rataRataTertimbang($nim);

        $this->render('akademik/transkrip', [
            'mahasiswa' => $mahasiswa,
            'daftarMk' => $daftarMk,
            'totalSks' => $totalSks,
            'rataTertimbang' => $rataTertimbang,
        ], 'Transkrip Nilai - ' . $mahasiswa['nama']);
    }
}
