<?php
// ============================================================
// app/core/Router.php
// Front Controller Router
// ============================================================

class Router
{
    private array $routes = [];

    // ── Route registration ────────────────────────────────────

    public function get(string $path, string $handler): void
    {
        $this->routes[] = ['GET', $path, $handler];
    }

    public function post(string $path, string $handler): void
    {
        $this->routes[] = ['POST', $path, $handler];
    }

    // ── Dispatch ──────────────────────────────────────────────

    public function dispatch(string $uri, string $method): void
    {
        // Strip query string
        $uri = strtok($uri, '?');

        // Remove base path prefix
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        if ($basePath && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        $uri = '/' . ltrim($uri, '/');

        foreach ($this->routes as [$routeMethod, $routePath, $handler]) {
            $pattern = $this->buildPattern($routePath);
            if ($routeMethod === strtoupper($method) &&
                preg_match($pattern, $uri, $matches)) {

                // Named params
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                [$class, $action] = explode('@', $handler);

                // Autoload controller
                $file = __DIR__ . '/../controllers/' . $class . '.php';
                if (!file_exists($file)) {
                    $this->abort(500, "Controller $class tidak ditemukan.");
                    return;
                }
                require_once $file;
                $ctrl = new $class();
                $ctrl->$action(...array_values($params));
                return;
            }
        }

        $this->abort(404, 'Halaman tidak ditemukan.');
    }

    private function buildPattern(string $path): string
    {
        $pattern = preg_replace('/\{(\w+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    private function abort(int $code, string $msg): void
    {
        http_response_code($code);
        require_once __DIR__ . '/../views/layouts/error.php';
        renderError($code, $msg);
    }
}
