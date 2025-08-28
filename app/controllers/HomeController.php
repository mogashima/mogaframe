<?php
namespace App\Controllers;

use Mogashima\Mogaframe\Core\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return $this->view('home', ['message' => 'Hello Framework!']);
    }
}
