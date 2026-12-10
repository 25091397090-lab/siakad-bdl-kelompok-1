<?php

declare(strict_types=1);

use App\Controllers\DosenController;
use App\Controllers\MahasiswaController;
use App\Controllers\MatakuliahController;
use App\Core\Router;

return static function (Router $router): void {
    // Route statis ('/tambah') didaftarkan sebelum route berparameter ('/{id}/ubah').

    // Mahasiswa
    $router->get('/mahasiswa', [MahasiswaController::class, 'index']);
    $router->get('/mahasiswa/tambah', [MahasiswaController::class, 'tambah']);
    $router->post('/mahasiswa/tambah', [MahasiswaController::class, 'simpan']);
    $router->get('/mahasiswa/{nim}/ubah', [MahasiswaController::class, 'ubah']);
    $router->post('/mahasiswa/{nim}/ubah', [MahasiswaController::class, 'perbarui']);
    $router->post('/mahasiswa/{nim}/hapus', [MahasiswaController::class, 'hapus']);

    // Dosen (+ beban mengajar, Soal 2d)
    $router->get('/dosen', [DosenController::class, 'index']);
    $router->get('/dosen/tambah', [DosenController::class, 'tambah']);
    $router->post('/dosen/tambah', [DosenController::class, 'simpan']);
    $router->get('/dosen/{nidn}/ubah', [DosenController::class, 'ubah']);
    $router->post('/dosen/{nidn}/ubah', [DosenController::class, 'perbarui']);
    $router->post('/dosen/{nidn}/hapus', [DosenController::class, 'hapus']);

    // Mata kuliah (+ dosen pengampu, Soal 2b)
    $router->get('/matakuliah', [MatakuliahController::class, 'index']);
    $router->get('/matakuliah/tambah', [MatakuliahController::class, 'tambah']);
    $router->post('/matakuliah/tambah', [MatakuliahController::class, 'simpan']);
    $router->get('/matakuliah/{kode_mk}/ubah', [MatakuliahController::class, 'ubah']);
    $router->post('/matakuliah/{kode_mk}/ubah', [MatakuliahController::class, 'perbarui']);
    $router->post('/matakuliah/{kode_mk}/hapus', [MatakuliahController::class, 'hapus']);
};
