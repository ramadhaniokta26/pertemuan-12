<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Siswa;
use Core\Controller;

class SiswaController extends Controller
{
    private Siswa $siswaModel;

    public function __construct()
    {
        $this->siswaModel = new Siswa();
    }

    // DAFTAR DATA (GET /siswa)
    public function index(): void
    {
        $this->view('siswa/index', [
            'title' => 'Daftar Siswa',
            'daftarSiswa' => $this->siswaModel->all(),
        ]);
    }

    // FORM TAMBAH (GET /siswa/tambah)
    public function create(): void
    {
        $this->view('siswa/create', [
            'title' => 'Tambah Data Siswa',
            'error' => '',
        ]);
    }

    // PROSES TAMBAH (POST /siswa/simpan)
    public function store(): void
    {
        $nis = trim((string) ($_POST['nis'] ?? ''));
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $kelas = trim((string) ($_POST['kelas'] ?? ''));
        $nilai = (int) ($_POST['nilai'] ?? 0);

        if ($nis === '' || $nama === '' || $kelas === '' || $nilai < 0 || $nilai > 100) {
            $this->view('siswa/create', [
                'title' => 'Tambah Data Siswa',
                'error' => 'Pastikan NIS, Nama, Kelas terisi dan Nilai antara 0-100.',
            ]);
            return;
        }

        $this->siswaModel->create($nis, $nama, $kelas, $nilai);
        $this->redirect('/siswa');
    }

    // FORM UBAH (GET /siswa/edit?id=1)
    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $siswa = $this->siswaModel->find($id);

        if ($siswa === null) {
            $this->redirect('/siswa');
        }

        $this->view('siswa/edit', [
            'title' => 'Ubah Data Siswa',
            'siswa' => $siswa,
            'error' => '',
        ]);
    }

    // PROSES UBAH (POST /siswa/update)
    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $nis = trim((string) ($_POST['nis'] ?? ''));
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $kelas = trim((string) ($_POST['kelas'] ?? ''));
        $nilai = (int) ($_POST['nilai'] ?? 0);

        if ($id <= 0 || $nis === '' || $nama === '' || $kelas === '' || $nilai < 0 || $nilai > 100) {
            $this->view('siswa/edit', [
                'title' => 'Ubah Data Siswa',
                'siswa' => ['id' => $id, 'nis' => $nis, 'nama' => $nama, 'kelas' => $kelas, 'nilai' => $nilai],
                'error' => 'Input tidak valid. Periksa kembali seluruh kolom.',
            ]);
            return;
        }

        $this->siswaModel->update($id, $nis, $nama, $kelas, $nilai);
        $this->redirect('/siswa');
    }

    // PROSES HAPUS (POST /siswa/hapus)
    public function destroy(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->siswaModel->delete($id);
        }

        $this->redirect('/siswa');
    }
}
