<?php
require_once dirname(__DIR__) . '/Core/Controller.php';

class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home');
    }
}
