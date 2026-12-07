<?php
namespace App\Controllers;

use App\Core\Model;
use App\Models\{Employee, Payroll};

class PayrollController extends ResourceController
{
    protected function config(): array
    {
        $emp = $this->options(Employee::all('name'), 'name');
        return [
            'menu' => 'payroll', 'title' => 'Payroll', 'model' => Payroll::class,
            'tabs' => ['Semua' => '1=1', 'Belum dibayar' => "payment_status!='Dibayar'", 'Dibayar' => "payment_status='Dibayar'"],
            'summary' => fn() => [['Total gaji periode ini', rupiah(array_sum(array_map(fn($p) => (float)$p->total_salary, Payroll::all())))], ['Karyawan', count(Employee::all()) . ' orang']],
            'fields' => [['employee_id', 'Karyawan', 'select', $emp], ['period', 'Periode', 'text'], ['basic_salary', 'Gaji pokok', 'number'], ['allowance', 'Tunjangan', 'number'], ['deduction', 'Potongan', 'number']],
            'row' => fn(Payroll $p) => ['title' => $emp[$p->employee_id] ?? '-', 'tag' => '#' . $p->period, 'meta' => rupiah($p->total_salary), 'status' => $p->payment_status],
        ];
    }
    protected function beforeSave(Model $m): void { $m->calculateSalary(); if (!$m->id) $m->updateStatus('Belum dibayar'); }
    protected function actions(Model $m): array
    {
        return $m->payment_status !== 'Dibayar' ? [['do' => 'paid', 'label' => 'Tandai dibayar', 'icon' => 'cash-coin']] : [];
    }
    protected function perform(string $do, Model $m, string $value): void { $m->updateStatus('Dibayar'); $m->save(); }
}
