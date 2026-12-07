<?php
namespace App\Controllers;

use App\Core\{Auth, Model};
use App\Models\{Approval, PaymentRequest};

class PaymentsController extends ResourceController
{
    protected function config(): array
    {
        return [
            'menu' => 'payments', 'title' => 'Payment Requests', 'model' => PaymentRequest::class,
            'tabs' => ['Semua' => '1=1', 'Menunggu' => "status='Menunggu'", 'Disetujui' => "status='Disetujui'", 'Dibayar' => "status='Dibayar'"],
            'fields' => [['purpose', 'Keperluan', 'text'], ['recipient', 'Penerima', 'text'], ['amount', 'Nominal (Rp)', 'number'], ['supporting_document', 'Dokumen pendukung (nama file)', 'text']],
            'row' => fn(PaymentRequest $r) => ['title' => $r->purpose, 'tag' => '#' . ($r->recipient ?: 'Pembayaran'), 'meta' => rupiah($r->amount), 'status' => $r->status],
        ];
    }
    protected function beforeSave(Model $m): void { if (!$m->id) { $m->user_id = Auth::user()->id; $m->submit(); } }
    protected function actions(Model $m): array
    {
        $u = Auth::user();
        if ($u->canApprove() && in_array($m->status, ['Menunggu', 'Diproses'], true))
            return [['do' => 'approve', 'label' => 'Setujui', 'icon' => 'check-lg'], ['do' => 'reject', 'label' => 'Tolak', 'icon' => 'x-lg']];
        // "Dibayar" hanya setelah ada konfirmasi pembayaran; persetujuan bukan bukti transfer berhasil.
        if (!$u->canApprove() && $m->status === 'Disetujui') return [['do' => 'confirm', 'label' => 'Konfirmasi dibayar', 'icon' => 'cash-coin']];
        return [];
    }
    protected function perform(string $do, Model $m, string $value): void
    {
        if ($do === 'confirm') { $m->confirmPayment(); $m->save(); return; }
        $a = new Approval(['approver_id' => Auth::user()->id]);
        $do === 'approve' ? $a->approve($m) : $a->reject($m);
    }
}
