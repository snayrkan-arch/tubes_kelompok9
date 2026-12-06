<?php
// ============================================================
// routes/web.php
// ============================================================

/** @var Router $router */

// ── Auth ──────────────────────────────────────────────────────
$router->get('/login',  'AuthController@loginForm');
$router->post('/login', 'AuthController@loginPost');
$router->get('/logout', 'AuthController@logout');

// ── Root → redirect ke login ──────────────────────────────────
$router->get('/', 'DashboardController@index');

// ── Dashboard ─────────────────────────────────────────────────
$router->get('/dashboard', 'DashboardController@index');

// ── Menu ──────────────────────────────────────────────────────
$router->get('/menu',              'MenuController@index');
$router->get('/menu/tambah',       'MenuController@create');
$router->post('/menu/tambah',      'MenuController@store');
$router->get('/menu/edit/{id}',    'MenuController@edit');
$router->post('/menu/edit/{id}',   'MenuController@update');
$router->post('/menu/hapus/{id}',  'MenuController@delete');
$router->post('/menu/toggle/{id}', 'MenuController@toggle');

// ── Users (hanya pemilik) ─────────────────────────────────────
$router->get('/users',              'UserController@index');
$router->get('/users/tambah',       'UserController@create');
$router->post('/users/tambah',      'UserController@store');
$router->get('/users/edit/{id}',    'UserController@edit');
$router->post('/users/edit/{id}',   'UserController@update');
$router->post('/users/hapus/{id}',  'UserController@delete');

// ── Pesanan ───────────────────────────────────────────────────
$router->get('/pesanan',                    'PesananController@index');
$router->get('/pesanan/baru',               'PesananController@create');
$router->post('/pesanan/baru',              'PesananController@store');
$router->get('/pesanan/{id}/detail',        'PesananController@detail');
$router->post('/pesanan/{id}/status',       'PesananController@updateStatus');
$router->get('/pesanan/{id}/struk',         'PesananController@struk');
$router->post('/pesanan/{id}/hapus',        'PesananController@delete');

// ── Pembayaran ────────────────────────────────────────────────
$router->get('/pembayaran/{id}',            'PembayaranController@form');
$router->post('/pembayaran/{id}/proses',    'PembayaranController@proses');
