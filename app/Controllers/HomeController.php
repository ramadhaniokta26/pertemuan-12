<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Siswa;
use Core\Controller;

class HomeController extends Controller
{
    public function index(): void
    {
        $siswaModel = new Siswa();
        $totalSiswa = count($siswaModel->all());

        $this->view('home/index', [
            'title' => 'Beranda Aplikasi Akademik MVC',
            'totalSiswa' => $totalSiswa,
        ]);
    }
}
