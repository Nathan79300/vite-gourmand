<?php
require_once dirname(__DIR__) . '/Core/Controller.php';

class MenuController extends Controller
{
    public function index(): void
    {
        $this->view('menus/index');
    }
}
