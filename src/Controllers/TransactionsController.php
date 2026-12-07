<?php
namespace App\Controllers;

use App\Core\{Auth, Model};
use App\Models\{Project, Transaction};

class TransactionsController extends ResourceController
{
    protected function config(): array
    {
        return [
            'menu' => 'transactions', 'title' => 'Transactions', 'model' => Transaction::class, 'order' => 'transaction_date DESC, id DESC',
            'tabs' => ['Semua' => '1=1', 'Masuk' => "type='Masuk'", 'Keluar' => "type='Keluar'"],
            'fields' => [
                ['transaction_date', 'Tanggal', 'date'], ['type', 'Jenis', 'select', ['Masuk' => 'Masuk', 'Keluar' => 'Keluar']],
                ['category', 'Kategori', 'text'], ['description', 'Keterangan', 'text'], ['amount', 'Nominal (Rp)', 'number'],
                ['funding_source', 'Sumber dana', 'select', ['Rekening' => 'Rekening', 'Kas kecil' => 'Kas kecil', 'Uang pribadi' => 'Uang pribadi']],
                ['project_id', 'Proyek (opsional)', 'fk', $this->options(Project::all(), 'project_name')], ['evidence', 'Bukti (nama file)', 'text'],
            ],
            'row' => fn(Transaction $t) => ['title' => $t->description, 'tag' => '#' . $t->category, 'meta' => tgl($t->transaction_date),
                'amount' => ($t->type === 'Masuk' ? '+ ' : '- ') . rupiah($t->amount), 'amount_class' => $t->type === 'Masuk' ? 'text-emerald-600' : 'text-red-600'],
        ];
    }
    protected function beforeSave(Model $m): void { if (!$m->id) $m->user_id = Auth::user()->id; }
}
