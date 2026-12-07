<?php
namespace App\Controllers;

use App\Core\Auth;

abstract class Controller
{
    abstract public function index(): void;

    protected function render(string $view, array $data = []): void
    {
        extract($data);
        $user = Auth::user();
        ob_start();
        require BASE_PATH . "/views/$view.php";
        $content = ob_get_clean();
        require BASE_PATH . '/views/layout.php';
    }
    protected function redirect(string $url): never { header('Location: ' . $url); exit; }
    protected function abort(int $code, string $msg): never { http_response_code($code); exit(e($msg)); }

    /** Wajib login dan punya hak akses ke menu ini. */
    protected function guard(string $menu): void
    {
        if (!Auth::check()) $this->redirect(url('auth', 'login'));
        if (!Auth::user()->checkPermission($menu)) $this->abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
    protected function verifyCsrf(): void
    {
        if (!hash_equals(csrf_token(), (string)($_POST['_csrf'] ?? ''))) $this->abort(419, 'Sesi formulir kedaluwarsa. Muat ulang halaman.');
    }
}
