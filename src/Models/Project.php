<?php
namespace App\Models;

use App\Core\{Database, Model};

class Project extends Model
{
    protected static string $table = 'projects';
    protected static array $fillable = ['project_name', 'contract_value', 'received_funds', 'choice_share', 'status'];

    /** Biaya diambil dari Transactions; alokasi dari ProjectAllocation. */
    public function calculateProjectFinance(): array
    {
        $st = Database::pdo()->prepare("SELECT COALESCE(SUM(amount),0) s FROM transactions WHERE project_id=? AND type='Keluar'");
        $st->execute([$this->id]);
        $alloc = 0.0; $rem = 0.0;
        foreach (ProjectAllocation::where('project_id = ?', [$this->id]) as $a) { $alloc += (float)$a->allocated_amount; $rem += $a->calculateRemaining(); }
        return ['expenses' => (float)$st->fetch()['s'], 'allocations' => $alloc, 'remaining_obligation' => $rem];
    }
}
