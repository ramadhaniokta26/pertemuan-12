<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../app/Models/Siswa.php';
require_once __DIR__ . '/../app/Controllers/HomeController.php';
require_once __DIR__ . '/../app/Controllers/SiswaController.php';

use App\Controllers\HomeController;
use App\Controllers\SiswaController;
use Core\Router;

$router = new Router();

// Route GET
$router->get('/', [HomeController::class, 'index']);
$router->get('/siswa', [SiswaController::class, 'index']);
$router->get('/siswa/tambah', [SiswaController::class, 'create']);
$router->get('/siswa/edit', [SiswaController::class, 'edit']);

// Route POST (untuk proses form tambah, ubah, dan hapus)
$router->post('/siswa/simpan', [SiswaController::class, 'store']);
$router->post('/siswa/update', [SiswaController::class, 'update']);
$router->post('/siswa/hapus', [SiswaController::class, 'destroy']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
