<?php
require __DIR__ . '/../vendor/autoload.php';

// Core の bootstrap を読み込む
require __DIR__ . '/../core/bootstrap.php';

use Mogashima\Mogaframe\Core\Router;

$router = new Router();

// ルート定義を読み込む
require __DIR__ . '/../routes/web.php';
require __DIR__ . '/../routes/api.php';

// リクエストをディスパッチ
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
