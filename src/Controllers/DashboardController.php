<?php
namespace App\Controllers;

use App\Models\{PettyCash, Transaction, Invoice, Reimbursement, PaymentRequest};
use App\Services\ChartService;

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->guard('dashboard');
        $month = ChartService::months()[0] ?? null;
        $unpaid = array_sum(array_map(fn(Invoice $i) => $i->calculateRemaining(), Invoice::all()));
        $open = count(Reimbursement::where("status NOT IN ('Dibayar','Ditolak')")) + count(PaymentRequest::where("status NOT IN ('Dibayar','Ditolak')"));
        $this->render('dashboard', [
            'title' => 'Dashboard', 'page' => 'dashboard', 'month' => $month,
            'totals' => ChartService::totals($month), 'petty' => PettyCash::current()->calculateBalance(), 'unpaid' => $unpaid, 'open' => $open,
            'recent' => Transaction::all('transaction_date DESC, id DESC'),
            'charts' => ['chartCashflow' => ChartService::cashflow(), 'chartCategory' => ChartService::expenseByCategory($month), 'chartInvoice' => ChartService::invoiceStatus()],
        ]);
    }
}
