<?php
namespace App\Controllers;

use App\Core\{Auth, Model};
use App\Models\{PettyCash, Transaction};

class CashController extends ResourceController
{
    protected function config(): array
    {
        return [
            'menu' => 'cash', 'title' => 'Cash & Petty Cash', 'model' => Transaction::class, 'base' => "funding_source='Kas kecil'", 'order' => 'transaction_date DESC, id DESC',
            'tabs' => ['Semua' => '1=1', 'Tambah dana' => "type='Masuk'", 'Pengeluaran' => "type='Keluar'"],
            'summary' => function () {
                $p = PettyCash::current();
                $out = array_sum(array_map(fn($t) => (float)$t->amount, Transaction::where("funding_source='Kas kecil' AND type='Keluar'")));
                return [['Saldo kas kecil', rupiah($p->calculateBalance())], ['Dana awal', rupiah($p->opening_balance)], ['Total keluar', rupiah($out)]];
            },
            'fields' => [['transaction_date', 'Tanggal', 'date'], ['type', 'Jenis', 'select', ['Masuk' => 'Tambah dana', 'Keluar' => 'Pengeluaran']],
                ['category', 'Kategori', 'text'], ['description', 'Keterangan', 'text'], ['amount', 'Nominal (Rp)', 'number'], ['evidence', 'Bukti (nama file)', 'text']],
            'row' => fn(Transaction $t) => ['title' => $t->description, 'tag' => '#' . $t->category, 'meta' => tgl($t->transaction_date),
                'amount' => rupiah($t->signed()), 'amount_class' => $t->type === 'Masuk' ? 'text-emerald-600' : 'text-red-600'],
        ];
    }
    protected function beforeSave(Model $m): void { $m->funding_source = 'Kas kecil'; if (!$m->id) $m->user_id = Auth::user()->id; }
}
