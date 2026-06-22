<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/utils/helpers.php';

use App\Config\Router;

session_start();

$uri = $_SERVER['REQUEST_URI'];
Router::route($uri);