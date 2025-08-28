<?php
namespace App\Controllers;

use Mogashima\Mogaframe\Core\Controller;

class HelloController extends Controller
{
    public function index()
    {
        return $this->json(['message' => 'Hello World']);
    }
}
