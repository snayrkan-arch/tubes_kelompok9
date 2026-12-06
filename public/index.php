<?php
// ============================================================
// public/index.php — Front Controller
// ============================================================

define('ROOT_PATH', dirname(__DIR__));

// ── Autoloader ────────────────────────────────────────────────
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/app/core/Database.php';
require_once ROOT_PATH . '/app/core/QueryBuilder.php';
require_once ROOT_PATH . '/app/core/Model.php';
require_once ROOT_PATH . '/app/core/View.php';
require_once ROOT_PATH . '/app/core/Controller.php';
require_once ROOT_PATH . '/app/core/Router.php';

// ── Session ───────────────────────────────────────────────────
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();

// ── View init ─────────────────────────────────────────────────
View::init();

// ── Router ────────────────────────────────────────────────────
$router = new Router();
require_once ROOT_PATH . '/routes/web.php';

// Dispatch
$uri    = $_SERVER['REQUEST_URI'] ?? '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$router->dispatch($uri, $method);
