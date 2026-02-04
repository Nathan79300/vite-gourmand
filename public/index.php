<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once dirname(__DIR__) . '/app/Core/helpers.php';
require_once dirname(__DIR__) . '/app/Core/Router.php';

$routes = require dirname(__DIR__) . '/routes/web.php';

$router = new Router($routes);
$router->dispatch($_SERVER['REQUEST_URI']);
