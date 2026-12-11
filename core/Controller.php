<?php

declare(strict_types=1);

namespace Core;

abstract class Controller
{
    /**
     * @param array<string, mixed> $data
     */
    protected function view(string $viewPath, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $contentView = __DIR__ . '/../app/Views/' . $viewPath . '.php';
        require __DIR__ . '/../app/Views/layout.php';
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }
}
