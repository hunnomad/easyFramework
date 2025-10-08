<?php
declare(strict_types=1);

use HunNomad\Database\Database;
use Smarty\Smarty;

$BASE_PATH  = dirname(__DIR__);
$APP_PATH   = $BASE_PATH . '/app';
$TPL_PATH   = $BASE_PATH . '/templates';
$TPLC_PATH  = $BASE_PATH . '/templates_c';
$CACHE_PATH = $BASE_PATH . '/cache';
$VENDOR_PATH= $BASE_PATH . '/vendor';

require $VENDOR_PATH . '/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable($BASE_PATH);
$dotenv->safeLoad();

$config = [
  'paths' => [
    'base'        => $BASE_PATH,
    'app'         => $APP_PATH,
    'templates'   => $TPL_PATH,
    'templates_c' => $TPLC_PATH,
    'cache'       => $CACHE_PATH,
    'controllers' => $APP_PATH . '/controllers',
  ],
];

// DB
$db  = new Database(
  $_ENV['MYSQL_HOST']   ?? '127.0.0.1',
  $_ENV['MYSQL_DBNAME'] ?? 'test',
  $_ENV['MYSQL_USER']   ?? 'root',
  $_ENV['MYSQL_PASS']   ?? '',
  $_ENV['MYSQL_PORT']   ?? '3306'
);
/** @var \PDO $pdo */
$pdo = $db->getConnection();

// Smarty 5.6
$smarty = new Smarty();
$smarty->setTemplateDir($config['paths']['templates']);
$smarty->setCompileDir($config['paths']['templates_c']);
$smarty->setCacheDir($config['paths']['cache']);
$smarty->assign('app_name', 'EasyFramework');

return [
  'pdo'    => $pdo,
  'smarty' => $smarty,
  'config' => $config,
];
