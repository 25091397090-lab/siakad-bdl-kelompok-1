<?php

declare(strict_types=1);

use App\Controllers\AkademikController;
use App\Core\Router;

return static function (Router $router): void {
    $router->get('/akademik/mahasiswa', [AkademikController::class, 'index']);
    $router->get('/akademik/mahasiswa/{nim}', [AkademikController::class, 'show']);
    $router->get('/akademik/mahasiswa/{nim}/transkrip', [AkademikController::class, 'transkrip']);
};
