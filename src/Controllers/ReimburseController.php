<?php
namespace App\Controllers;

use App\Core\{Auth, Model};
use App\Models\Reimbursement;

class ReimburseController extends ResourceController
{
    protected function config(): array
    {
        return [
            'menu' => 'reimburse', 'title' => 'Reimbursement', 'model' => Reimbursement::class,
            'tabs' => ['Semua' => '1=1', 'Menunggu' => "status='Menunggu'", 'Diproses' => "status='Diproses'", 'Dibayar' => "status='Dibayar'"],
            'fields' => [['purpose', 'Keperluan', 'text'], ['amount', 'Nominal (Rp)', 'number'], ['submission_date', 'Tanggal', 'date'], ['evidence', 'Bukti pembayaran (nama file)', 'text']],
            'row' => fn(Reimbursement $r) => ['title' => $r->purpose, 'tag' => '#Reimburse', 'meta' => rupiah($r->amount), 'status' => $r->status],
        ];
    }
    protected function beforeSave(Model $m): void { if (!$m->id) { $m->user_id = Auth::user()->id; $m->submit(); } }
    protected function actions(Model $m): array
    {
        return match ($m->status) {
            'Menunggu' => [['do' => 'approve', 'label' => 'Proses', 'icon' => 'check-lg'], ['do' => 'reject', 'label' => 'Tolak', 'icon' => 'x-lg']],
            'Diproses' => [['do' => 'paid', 'label' => 'Tandai dibayar', 'icon' => 'cash-coin']],
            default => [],
        };
    }
    protected function perform(string $do, Model $m, string $value): void
    {
        match ($do) { 'approve' => $m->approve(), 'reject' => $m->reject(), 'paid' => $m->markAsPaid() };
        $m->save();
    }
}
