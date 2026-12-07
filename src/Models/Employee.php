<?php
namespace App\Models;

use App\Core\Model;

class Employee extends Model
{
    protected static string $table = 'employees';
    protected static array $fillable = ['name', 'position', 'employment_status'];
}
