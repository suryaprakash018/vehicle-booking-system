<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

abstract class Controller
{
    public function __construct(protected Application $app)
    {
    }

    protected function render(string $view, array $data = [], string $layout = 'app'): void
    {
        $viewPath = ROOT_PATH . '/views/' . $view . '.php';
        $layoutPath = ROOT_PATH . '/views/layouts/' . $layout . '.php';

        if (!is_file($viewPath)) {
            throw new RuntimeException(sprintf('View [%s] could not be found.', $view));
        }

        if (!is_file($layoutPath)) {
            throw new RuntimeException(sprintf('Layout [%s] could not be found.', $layout));
        }

        $title = $data['title'] ?? $this->app->config('name', 'RideReserve');
        $routeName = $this->app->routeName();

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewPath;
        $content = (string) ob_get_clean();

        require $layoutPath;
    }

    protected function request(): Request
    {
        return $this->app->request();
    }

    protected function redirect(string $location): never
    {
        header('Location: ' . $location);
        exit;
    }

    protected function csrfIsValid(): bool
    {
        return Csrf::verify((string) $this->request()->input('_token', ''));
    }
}
