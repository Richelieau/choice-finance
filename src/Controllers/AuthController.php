<?php
namespace App\Controllers;

use App\Models\User;

class AuthController extends Controller
{
    public function index(): void { $this->login(); }

    public function login(): void
    {
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->verifyCsrf();
            $u = User::attempt(trim($_POST['email'] ?? ''), $_POST['password'] ?? '');
            if ($u) { $u->login(); $this->redirect(url('dashboard')); }
            $error = 'Email atau kata sandi salah.';
        }
        require BASE_PATH . '/views/login.php';
    }
    public function logout(): void
    {
        if (\App\Core\Auth::check()) \App\Core\Auth::user()->logout();
        $this->redirect(url('auth', 'login'));
    }
}
