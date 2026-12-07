<?php
namespace App\Controllers;

use App\Core\Model;
use App\Models\{Client, Invoice, InvoicePayment};

class InvoicesController extends ResourceController
{
    protected function config(): array
    {
        $clients = $this->options(Client::all('name'), 'name');
        return [
            'menu' => 'invoices', 'title' => 'Clients & Invoices', 'model' => Invoice::class,
            'tabs' => ['Semua' => '1=1', 'Belum dibayar' => "status!='Lunas'", 'Lunas' => "status='Lunas'"],
            'summary' => fn() => [['Total tagihan', rupiah(array_sum(array_map(fn($i) => (float)$i->total_amount, Invoice::all())))],
                ['Sisa piutang', rupiah(array_sum(array_map(fn(Invoice $i) => $i->calculateRemaining(), Invoice::all())))]],
            'fields' => [['client_id', 'Klien', 'select', $clients], ['invoice_number', 'Nomor invoice', 'text'], ['issue_date', 'Tanggal terbit', 'date'], ['due_date', 'Jatuh tempo', 'date'], ['total_amount', 'Total tagihan (Rp)', 'number']],
            'row' => fn(Invoice $i) => ['title' => ($clients[$i->client_id] ?? '-') . ' · ' . $i->invoice_number, 'tag' => 'Sisa ' . rupiah($i->calculateRemaining()), 'meta' => 'Tempo ' . tgl($i->due_date),
                'amount' => rupiah($i->total_amount), 'status' => $i->status],
        ];
    }
    protected function beforeSave(Model $m): void { if (!$m->id) $m->paid_amount = 0; $m->updateStatus(); }
    protected function actions(Model $m): array
    {
        return $m->status !== 'Lunas' ? [['do' => 'pay', 'label' => 'Catat pembayaran', 'icon' => 'cash-coin', 'prompt' => 'Nominal pembayaran diterima (Rp):', 'default' => (int)$m->calculateRemaining()]] : [];
    }
    protected function perform(string $do, Model $m, string $value): void
    {
        $amount = (float)$value;
        if ($amount <= 0 || $amount > $m->calculateRemaining()) { flash('Nominal tidak valid (maksimal sisa tagihan).'); return; }
        (new InvoicePayment(['invoice_id' => $m->id, 'payment_date' => date('Y-m-d'), 'amount' => $amount]))->recordPayment($m);
        flash('Pembayaran dicatat dan masuk ke Transactions.');
    }
}
