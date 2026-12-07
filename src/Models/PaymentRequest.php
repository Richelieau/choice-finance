<?php
namespace App\Models;

use App\Core\Model;

class PaymentRequest extends Model
{
    protected static string $table = 'payment_requests';
    protected static array $fillable = ['user_id', 'recipient', 'purpose', 'amount', 'supporting_document', 'status'];
    public function submit(): void { $this->status = 'Menunggu'; }
    public function updateStatus(string $s): void { $this->status = $s; }
    /** Hanya dipanggil setelah ada konfirmasi pembayaran. */
    public function confirmPayment(): void { $this->status = 'Dibayar'; }
}
