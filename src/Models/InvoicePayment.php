<?php
namespace App\Models;

use App\Core\{Auth, Model};

class InvoicePayment extends Model
{
    protected static string $table = 'invoice_payments';
    protected static array $fillable = ['invoice_id', 'transaction_id', 'payment_date', 'amount'];

    /** Mencatat pembayaran: buat transaksi pemasukan, simpan pembayaran, perbarui invoice. */
    public function recordPayment(Invoice $invoice): void
    {
        $client = Client::find((int)$invoice->client_id);
        $t = new Transaction(['transaction_date' => $this->payment_date, 'type' => 'Masuk', 'category' => 'Pemasukan',
            'description' => 'Pembayaran ' . ($client?->name ?? '') . ' ' . $invoice->invoice_number, 'amount' => $this->amount,
            'funding_source' => 'Rekening', 'user_id' => Auth::user()?->id]);
        $t->save();
        $this->transaction_id = $t->id;
        $this->save();
        $invoice->paid_amount = (float)$invoice->paid_amount + (float)$this->amount;
        $invoice->updateStatus();
        $invoice->save();
    }
}
