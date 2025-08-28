<?php
namespace Mogashima\Mogaframe\Core;

use Mogashima\Mogaframe\Core\Exceptions\RouteNotFoundException;

class Router
{
    protected array $routes = [];

    public function get(string $uri, $action)
    {
        $this->routes['GET'][$uri] = $action;
    }

    public function dispatch(string $uri, string $method, $routeType = 'web')
    {
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);

        // publicディレクトリ部分を自動で削除
        if (strpos($uri, $scriptName) === 0) {
            $uri = substr($uri, strlen($scriptName));
        }

        // 先頭の / を除去
        $uri = ltrim($uri, '/');

        $path = parse_url($uri, PHP_URL_PATH);

        if (isset($this->routes[$method][$path])) {
            $action = $this->routes[$method][$path];

            if (is_callable($action)) {
                return call_user_func($action);
            }

            if (is_string($action)) {
                [$controller, $method] = explode('@', $action);
                $controller            = "App\\Controllers\\{$controller}";
                $instance              = new $controller;
                return $instance->$method();
            }
        }

        // ルートが見つからなかった場合は例外を投げる
        throw new RouteNotFoundException();
    }
}
