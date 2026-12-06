<?php
// ============================================================
// app/core/View.php
// View renderer helper
// ============================================================

class View
{
    private static string $layoutsDir   = '';
    private static string $viewsDir     = '';

    public static function init(): void
    {
        self::$layoutsDir = __DIR__ . '/../views/layouts/';
        self::$viewsDir   = __DIR__ . '/../views/';
    }

    /**
     * Render a view file within the main layout.
     *
     * @param string $view     e.g. 'dashboard/index'
     * @param array  $data     variables to extract into the view
     * @param string $layout   layout file (without .php)
     */
    public static function render(
        string $view,
        array  $data   = [],
        string $layout = 'main'
    ): void {
        extract($data, EXTR_SKIP);

        // Capture view content
        ob_start();
        $viewFile = self::$viewsDir . $view . '.php';
        if (!file_exists($viewFile)) {
            ob_end_clean();
            die("View tidak ditemukan: $view");
        }
        include $viewFile;
        $content = ob_get_clean();

        // Render into layout
        $layoutFile = self::$layoutsDir . $layout . '.php';
        if (!file_exists($layoutFile)) {
            echo $content;
            return;
        }
        include $layoutFile;
    }

    /**
     * Render a view without any layout (plain output).
     */
    public static function partial(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        $viewFile = self::$viewsDir . $view . '.php';
        if (!file_exists($viewFile)) {
            die("Partial tidak ditemukan: $view");
        }
        include $viewFile;
    }

    public static function redirect(string $url): void
    {
        header('Location: ' . BASE_URL . $url);
        exit;
    }

    public static function json(mixed $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
