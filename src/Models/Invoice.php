<?php
namespace App\Models;

use App\Core\Model;

class Invoice extends Model
{
    protected static string $table = 'invoices';
    protected static array $fillable = ['client_id', 'invoice_number', 'issue_date', 'due_date', 'total_amount', 'paid_amount', 'status'];

    public function calculateRemaining(): float { return (float)$this->total_amount - (float)$this->paid_amount; }
    public function updateStatus(): void
    {
        $this->status = (float)$this->paid_amount >= (float)$this->total_amount ? 'Lunas' : ((float)$this->paid_amount > 0 ? 'Sebagian' : 'Belum dibayar');
    }
}
