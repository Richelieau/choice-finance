<?php
namespace App\Controllers;

use App\Models\Transaction;
use App\Services\ChartService;

class ReportsController extends Controller
{
    private function month(): ?string
    {
        $m = $_GET['month'] ?? ''; return preg_match('/^\d{4}-\d{2}$/', $m) ? $m : null;
    }
    public function index(): void
    {
        $this->guard('reports');
        $m = $this->month();
        $this->render('reports', [
            'title' => 'Reports', 'page' => 'reports', 'month' => $m, 'months' => ChartService::months(), 'totals' => ChartService::totals($m),
            'charts' => ['chartCashflow' => ChartService::cashflow(), 'chartCategory' => ChartService::expenseByCategory($m), 'chartProject' => ChartService::projects(), 'chartInvoice' => ChartService::invoiceStatus()],
        ]);
    }
    /** Export CSV (bisa dibuka di Excel). */
    public function export(): void
    {
        $this->guard('reports');
        $m = $this->month();
        $rows = $m ? Transaction::where("strftime('%Y-%m', transaction_date) = ?", [$m], 'transaction_date') : Transaction::all('transaction_date');
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="laporan-' . ($m ?? 'semua') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Tanggal', 'Jenis', 'Kategori', 'Keterangan', 'Nominal', 'Sumber dana']);
        foreach ($rows as $t) fputcsv($out, [$t->transaction_date, $t->type, $t->category, $t->description, $t->amount, $t->funding_source]);
        exit;
    }
}
