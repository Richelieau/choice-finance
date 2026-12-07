<?php
namespace App\Controllers;

use App\Models\Project;

class ProjectsController extends ResourceController
{
    protected function config(): array
    {
        return [
            'menu' => 'projects', 'title' => 'Project Finance', 'model' => Project::class,
            'summary' => fn() => [['Nilai kontrak', rupiah(array_sum(array_map(fn($p) => (float)$p->contract_value, Project::all())))],
                ['Dana diterima', rupiah(array_sum(array_map(fn($p) => (float)$p->received_funds, Project::all())))]],
            'fields' => [['project_name', 'Nama proyek', 'text'], ['contract_value', 'Nilai kontrak (Rp)', 'number'], ['received_funds', 'Dana diterima (Rp)', 'number'],
                ['choice_share', 'Hak CHOICE (Rp)', 'number'], ['status', 'Status', 'select', ['Berjalan' => 'Berjalan', 'Selesai' => 'Selesai']]],
            'row' => function (Project $p) {
                $f = $p->calculateProjectFinance();
                return ['title' => $p->project_name, 'tag' => 'Biaya ' . rupiah($f['expenses']), 'meta' => 'Kontrak ' . rupiah($p->contract_value),
                    'amount' => 'Diterima ' . rupiah($p->received_funds), 'status' => $p->status];
            },
        ];
    }
}
