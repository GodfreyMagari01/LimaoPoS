<?php
abstract class Controller
{
    protected array $data = [];

    protected function render(string $view, array $data = []): void
    {
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            throw new RuntimeException('View not found: ' . $view);
        }

        $this->data = $data;
        extract($data);
        $urls = require __DIR__ . '/../config/global_url.php';

        include __DIR__ . '/../views/layout/header.php';
        include $viewFile;
        include __DIR__ . '/../views/layout/footer.php';
    }

    protected function renderPartial(string $view, array $data = []): void
    {
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            throw new RuntimeException('View not found: ' . $view);
        }

        extract($data);
        include $viewFile;
    }
}
