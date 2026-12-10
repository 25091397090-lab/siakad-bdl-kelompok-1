<?php

declare(strict_types=1);

use App\Controllers\KrsController;
use App\Core\Router;

return static function (Router $router): void {
    $router->get('/krs', [KrsController::class, 'index']);
    $router->post('/krs', [KrsController::class, 'store']);
    $router->post('/krs/nilai', [KrsController::class, 'updateNilai']);
    $router->post('/krs/hapus', [KrsController::class, 'destroy']);
};
