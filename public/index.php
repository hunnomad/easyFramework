<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH',  BASE_PATH . '/app');
define('VENDOR_PATH', BASE_PATH . '/vendor');

chdir(BASE_PATH);

// Composer autoload
require VENDOR_PATH . '/autoload.php';

// Router + bootstrap
require APP_PATH . '/Router.php';
$kernel = require APP_PATH . '/bootstrap.php';

$config = $kernel['config'];
$pdo    = $kernel['pdo'];
$smarty = $kernel['smarty'];

// Routing
$route = Router::parse($_SERVER['REQUEST_URI'] ?? '/', '');

// Slug → rövid osztálynév (pl. MapController)
$short = Router::toControllerClass($route['controller']);

// Teljesen minősített név (namespace-szel)
$fqn = 'App\\Controllers\\' . $short;

// PSR-4 autoload miatt **NEM** kell manuális require
if (!class_exists($fqn)) {
    http_response_code(404);
    echo "404 - Controller class not found: {$fqn}";
    exit;
}

$controller = new $fqn($pdo, $smarty, $config);
$controller->index($route['params']);
