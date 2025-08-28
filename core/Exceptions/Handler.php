<?php
namespace Mogashima\Mogaframe\Core\Exceptions;

class Handler
{
    protected string $type;

    public function __construct(string $type = 'api')
    {
        $this->type = $type; // 'web' or 'api'
    }

    public function handle(\Throwable $e)
    {
        $status = $e instanceof RouteNotFoundException ? 404 : 500;

        if ($this->type === 'api') {
            http_response_code($status);
            echo json_encode([
                'error' => $e->getMessage(),
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code($status);
            echo "<h1>エラー</h1>";
            echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
        }
    }
}
