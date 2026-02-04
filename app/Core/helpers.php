<?php

function app_config(string $key)
{
    static $config = null;
    if ($config === null) {
        $config = require dirname(__DIR__, 2) . '/config/app.php';
    }
    return $config[$key] ?? null;
}

function url(string $path = ''): string
{
    $base = rtrim(app_config('base_url'), '/');
    $path = '/' . ltrim($path, '/');
    return $base . ($path === '/' ? '' : $path);
}
