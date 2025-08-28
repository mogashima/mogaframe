<?php
namespace Mogashima\Mogaframe\Core;

use Mogashima\Mogaframe\Core\Exceptions\Handler as CoreHandler;

// Composer のオートロードは index.php で require されている前提

// 1. 例外ハンドラの登録
$appHandlerFile = __DIR__ . '/../app/Exceptions/Handler.php';
if (file_exists($appHandlerFile)) {
    require_once $appHandlerFile;
    $handlerClass = 'App\\Exceptions\\Handler';
} else {
    $handlerClass = CoreHandler::class;
}

$handler = new $handlerClass();

set_exception_handler(function ($e) use ($handler) {
    $handler->handle($e);
});

// 2. その他の bootstrap 処理をここでまとめられる
// 例：セッション開始、設定読み込み、DB接続など
// session_start();
// Config::load(__DIR__ . '/../config/app.php');
