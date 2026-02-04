<?php
require_once dirname(__DIR__) . '/Core/Controller.php';

class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->view('auth/login');
    }
}
