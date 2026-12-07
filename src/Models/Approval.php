<?php
namespace App\Models;

use App\Core\Model;

class Approval extends Model
{
    protected static string $table = 'approvals';
    protected static array $fillable = ['payment_request_id', 'approver_id', 'decision', 'notes', 'approval_date'];

    public function approve(PaymentRequest $r): void { $this->decide($r, 'Disetujui'); }
    public function reject(PaymentRequest $r): void { $this->decide($r, 'Ditolak'); }
    private function decide(PaymentRequest $r, string $d): void
    {
        $this->decision = $d; $this->payment_request_id = $r->id; $this->approval_date = date('Y-m-d'); $this->save();
        $r->updateStatus($d); $r->save();
    }
}
