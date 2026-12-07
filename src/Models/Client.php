<?php
namespace App\Models;

use App\Core\Model;

class Client extends Model
{
    protected static string $table = 'clients';
    protected static array $fillable = ['name', 'contact', 'service_type', 'address'];
}
