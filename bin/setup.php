<?php
// Membuat database SQLite + data awal.  Pakai:  php bin/setup.php   (tambah --fresh untuk reset)
require __DIR__ . '/../src/bootstrap.php';

$file = BASE_PATH . '/database/choice.sqlite';
if (in_array('--fresh', $argv, true) && is_file($file)) unlink($file);
if (is_file($file)) { echo "Database sudah ada. Jalankan dengan --fresh untuk mengulang.\n"; exit(1); }
App\Core\Seeder::run();
echo "Selesai. Login: aira@choice.id / password123\n";
