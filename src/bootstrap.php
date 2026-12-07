<?php
declare(strict_types=1);

session_start();
define('BASE_PATH', dirname(__DIR__));

// Autoloader sederhana: App\Models\User => src/Models/User.php
spl_autoload_register(function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $file = BASE_PATH . '/src/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (is_file($file)) require $file;
    }
});
require BASE_PATH . '/src/helpers.php';
