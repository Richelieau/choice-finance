<?php
namespace App\Models;

use App\Core\Model;

class Role extends Model
{
    protected static string $table = 'roles';
    protected static array $fillable = ['name', 'description'];
    public const ADMIN = 1, PAYER = 2, DIRECTOR = 3;
    /** Hak akses menu per role (final ditentukan CHOICE). */
    public const MENUS = [
        self::ADMIN    => ['dashboard', 'transactions', 'cash', 'reimburse', 'payroll', 'invoices', 'projects', 'payments', 'reports'],
        self::PAYER    => ['dashboard', 'payments'],
        self::DIRECTOR => ['dashboard', 'payments', 'reports'],
    ];
}
