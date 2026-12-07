<?php
namespace App\Models;

use App\Core\Model;

class ProjectAllocation extends Model
{
    protected static string $table = 'project_allocations';
    protected static array $fillable = ['project_id', 'recipient', 'allocated_amount', 'paid_amount', 'status'];
    public function calculateRemaining(): float { return (float)$this->allocated_amount - (float)$this->paid_amount; }
}
