<?php

declare(strict_types=1);

if (!function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Aplikasi MVC') ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 840px; margin: 24px auto; padding: 0 16px; }
        nav { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #d0d7de; }
        nav a { margin-right: 14px; text-decoration: none; font-weight: bold; color: #0969da; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #d0d7de; padding: 8px; text-align: left; }
        th { background: #f6f8fa; }
        .field { margin-bottom: 12px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input { width: 100%; padding: 8px; box-sizing: border-box; }
        button, .btn { padding: 7px 12px; cursor: pointer; text-decoration: none; }
        .err { color: #cf222e; font-weight: bold; margin-bottom: 12px; }
    </style>
</head>
<body>
    <nav>
        <a href="/">Beranda</a>
        <a href="/siswa">Data Siswa</a>
        <a href="/siswa/tambah">+ Tambah Siswa</a>
    </nav>

    <?php require $contentView; ?>
</body>
</html>
