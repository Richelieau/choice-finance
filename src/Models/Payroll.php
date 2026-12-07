<?php
namespace App\Models;

use App\Core\Model;

class Payroll extends Model
{
    protected static string $table = 'payroll';
    protected static array $fillable = ['employee_id', 'period', 'basic_salary', 'allowance', 'deduction', 'total_salary', 'payment_status'];

    public function calculateSalary(): float
    {
        return $this->total_salary = (float)$this->basic_salary + (float)$this->allowance - (float)$this->deduction;
    }
    public function updateStatus(string $s): void { $this->payment_status = $s; }
}
