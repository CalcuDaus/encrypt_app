<?php
session_start();

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/helpers.php';

use App\Core\EnvParser;

// Load environment variables
EnvParser::load(__DIR__ . '/../.env');

// Dynamically determine the base path (e.g. /encrypt_app/public)
$scriptName = $_SERVER['SCRIPT_NAME'];
$basePath = dirname($scriptName);
if ($basePath === '/' || $basePath === '\\') {
    $basePath = '';
}
// Normalize slashes for Windows
$basePath = str_replace('\\', '/', $basePath);
define('BASE_URL', $basePath);

$method = $_SERVER['REQUEST_METHOD'];

// Check query parameter 'r' first (universal support for Nginx, Apache, IIS without rewrites)
if (isset($_GET['r']) && $_GET['r'] !== '') {
    $uri = '/' . ltrim($_GET['r'], '/');
} else {
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if ($basePath !== '' && str_starts_with($uri, $basePath)) {
        $uri = substr($uri, strlen($basePath));
    }
    if (str_starts_with($uri, '/index.php')) {
        $uri = substr($uri, strlen('/index.php'));
    }
}

if ($uri === '' || $uri === false) {
    $uri = '/';
}

// Define routes manually
$routes = [
    'GET' => [
        '/' => 'DashboardController@index',
        '/login' => 'AuthController@showLogin',
        '/register' => 'AuthController@showRegister',
        '/encrypt' => 'EncryptionController@create',
        '/decrypt' => 'DecryptionController@create',
        '/history' => 'HistoryController@index',
        '/education/aes-128' => 'EducationController@index',
        '/logout' => 'AuthController@logout',
    ],
    'POST' => [
        '/login' => 'AuthController@login',
        '/register' => 'AuthController@register',
        '/encrypt' => 'EncryptionController@store',
        '/decrypt' => 'DecryptionController@store',
    ]
];

// Handle Route matching
if (isset($routes[$method][$uri])) {
    $action = $routes[$method][$uri];
    list($controllerName, $methodName) = explode('@', $action);
    $controllerClass = "\\App\\Controllers\\{$controllerName}";

    if (class_exists($controllerClass)) {
        $controller = new $controllerClass();
        if (method_exists($controller, $methodName)) {
            $controller->$methodName();
            exit;
        } else {
            http_response_code(500);
            echo "Method $methodName not found in $controllerClass";
            exit;
        }
    } else {
        http_response_code(500);
        echo "Controller $controllerClass not found";
        exit;
    }
} else {
    // Check dynamic routes like /history/{id} or /download/encrypted/{id}
    if ($method === 'GET') {
        if (preg_match('#^/history/(\d+)$#', $uri, $matches)) {
            (new \App\Controllers\HistoryController())->show((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/download/encrypted/(\d+)$#', $uri, $matches)) {
            (new \App\Controllers\EncryptionController())->download((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/download/decrypted/(\d+)$#', $uri, $matches)) {
            (new \App\Controllers\DecryptionController())->download((int)$matches[1]);
            exit;
        }
    }

    http_response_code(404);
    echo "404 Not Found ($uri)";
    exit;
}
