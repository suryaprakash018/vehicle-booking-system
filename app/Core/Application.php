<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

class Application
{
    private Database $database;
    private Request $request;
    private ?string $routeName = null;

    public function __construct(
        private array $config,
        array $databaseConfig,
        private array $routes
    ) {
        Session::start($this->config['session'] ?? []);
        $this->database = new Database($databaseConfig);
        $this->request = new Request();
    }

    public function config(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->config;
        }

        $segments = explode('.', $key);
        $value = $this->config;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }

    public function db(): \PDO
    {
        return $this->database->connection();
    }

    public function request(): Request
    {
        return $this->request;
    }

    public function routeName(): ?string
    {
        return $this->routeName;
    }

    public function dispatch(string $routeName): void
    {
        if (!isset($this->routes[$routeName])) {
            throw new RuntimeException(sprintf('Route [%s] is not defined.', $routeName));
        }

        $this->routeName = $routeName;
        $route = $this->routes[$routeName];
        $this->runMiddleware($route['middleware'] ?? []);

        [$controllerClass, $method] = $route['action'];
        $controller = new $controllerClass($this);
        $controller->{$method}();
    }

    private function runMiddleware(array $middlewares): void
    {
        foreach ($middlewares as $middleware) {
            switch ($middleware) {
                case 'auth:user':
                    if (!Auth::checkUser()) {
                        Session::flash('message', [
                            'type' => 'warning',
                            'text' => 'Please log in to continue with your booking.',
                        ]);
                        $this->redirect(base_url('login.php'));
                    }
                    break;

                case 'guest:user':
                    if (Auth::checkUser()) {
                        $this->redirect(base_url('my_bookings.php'));
                    }
                    break;

                case 'auth:admin':
                    if (!Auth::checkAdmin()) {
                        Session::flash('message', [
                            'type' => 'warning',
                            'text' => 'Please sign in as an administrator to continue.',
                        ]);
                        $this->redirect(base_url('admin/login.php'));
                    }
                    break;

                case 'guest:admin':
                    if (Auth::checkAdmin()) {
                        $this->redirect(base_url('admin/index.php'));
                    }
                    break;
            }
        }
    }

    private function redirect(string $location): never
    {
        header('Location: ' . $location);
        exit;
    }
}
