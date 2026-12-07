<?php
namespace App\Core;

final class Menu
{
    /** kunci => [label, ikon Bootstrap Icons] */
    public const ITEMS = [
        'dashboard'    => ['Dashboard', 'grid-1x2'],
        'transactions' => ['Transactions', 'arrow-left-right'],
        'cash'         => ['Cash & Petty Cash', 'wallet2'],
        'reimburse'    => ['Reimbursement', 'receipt'],
        'payroll'      => ['Payroll', 'people'],
        'invoices'     => ['Clients & Invoices', 'file-earmark-text'],
        'projects'     => ['Project Finance', 'kanban'],
        'payments'     => ['Payment Requests', 'send-check'],
        'reports'      => ['Reports', 'bar-chart-line'],
    ];
}
