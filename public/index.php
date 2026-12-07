<?php
// Front controller: index.php?page=transactions&action=index
declare(strict_types=1);
require __DIR__ . '/../src/bootstrap.php';

use App\Controllers as C;

if (!is_file(BASE_PATH . '/database/choice.sqlite')) exit('Database belum dibuat. Jalankan: php bin/setup.php');

const ROUTES = [
    'auth' => C\AuthController::class, 'dashboard' => C\DashboardController::class, 'transactions' => C\TransactionsController::class,
    'cash' => C\CashController::class, 'reimburse' => C\ReimburseController::class, 'payroll' => C\PayrollController::class,
    'invoices' => C\InvoicesController::class, 'projects' => C\ProjectsController::class, 'payments' => C\PaymentsController::class, 'reports' => C\ReportsController::class,
];
const ACTIONS = ['index', 'login', 'logout', 'save', 'delete', 'act', 'export'];

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';
$class = ROUTES[$page] ?? null;
if (!$class || !in_array($action, ACTIONS, true) || !method_exists($class, $action)) { http_response_code(404); exit('Halaman tidak ditemukan.'); }
(new $class())->$action();
