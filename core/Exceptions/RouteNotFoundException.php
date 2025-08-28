<?php
namespace Mogashima\Mogaframe\Core\Exceptions;

use Exception;

class RouteNotFoundException extends Exception
{
    protected $message = '指定されたルートが見つかりません。';
}
