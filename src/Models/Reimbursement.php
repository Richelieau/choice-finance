<?php
namespace App\Models;

use App\Core\Model;

class Reimbursement extends Model
{
    protected static string $table = 'reimbursements';
    protected static array $fillable = ['user_id', 'purpose', 'amount', 'submission_date', 'evidence', 'status'];
    public function submit(): void { $this->status = 'Menunggu'; }
    public function approve(): void { $this->status = 'Diproses'; }
    public function reject(): void { $this->status = 'Ditolak'; }
    public function markAsPaid(): void { $this->status = 'Dibayar'; }
}
