<?php
// ============================================================
// app/core/Controller.php
// Base Controller
// ============================================================

abstract class Controller
{
    protected function view(string $view, array $data = [], string $layout = 'main'): void
    {
        View::render($view, $data, $layout);
    }

    protected function redirect(string $path): void
    {
        View::redirect($path);
    }

    protected function json(mixed $data, int $code = 200): void
    {
        View::json($data, $code);
    }

    // ── Auth helpers ──────────────────────────────────────────

    protected function requireAuth(): void
    {
        if (empty($_SESSION['user'])) {
            $this->redirect('/login');
        }
    }

    protected function requireRole(string ...$roles): void
    {
        $this->requireAuth();
        $userRole = $_SESSION['user']['role'] ?? '';
        if (!in_array($userRole, $roles, true)) {
            http_response_code(403);
            View::partial('layouts/forbidden');
            exit;
        }
    }

    protected function currentUser(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    protected function isPemilik(): bool
    {
        return ($_SESSION['user']['role'] ?? '') === 'pemilik';
    }

    // ── Flash messages ────────────────────────────────────────

    protected function flash(string $type, string $msg): void
    {
        $_SESSION['flash'] = compact('type', 'msg');
    }

    protected function getFlash(): ?array
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    // ── CSRF ──────────────────────────────────────────────────

    protected function generateToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    protected function verifyToken(): bool
    {
        $token = $_POST['csrf_token'] ?? '';
        return hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    // ── Input sanitizer ───────────────────────────────────────

    protected function input(string $key, mixed $default = null): mixed
    {
        $val = $_POST[$key] ?? $_GET[$key] ?? $default;
        if (is_string($val)) {
            return htmlspecialchars(trim($val), ENT_QUOTES, 'UTF-8');
        }
        return $val;
    }
}
