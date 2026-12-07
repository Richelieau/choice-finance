<?php
namespace App\Models;

use App\Core\Model;

class Transaction extends Model
{
    protected static string $table = 'transactions';
    protected static array $fillable = ['transaction_date', 'type', 'category', 'description', 'amount', 'funding_source', 'evidence', 'user_id', 'project_id'];

    public function signed(): float { return $this->type === 'Masuk' ? (float)$this->amount : -(float)$this->amount; }
}
