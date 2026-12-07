<form method="get" class="flex flex-wrap items-center gap-2 mb-4">
  <input type="hidden" name="page" value="reports">
  <select name="month" class="form-select w-auto" onchange="this.form.submit()">
    <option value="">Semua periode</option>
    <?php foreach ($months as $mo): ?><option value="<?= e($mo) ?>" <?= $mo === $month ? 'selected' : '' ?>><?= e($mo) ?></option><?php endforeach; ?>
  </select>
  <a class="btn btn-outline-secondary rounded-pill" href="<?= url('reports', 'export', $month ? ['month' => $month] : []) ?>"><i class="bi bi-download me-1"></i>Export CSV (Excel)</a>
  <button type="button" class="btn btn-outline-secondary rounded-pill" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak / PDF</button>
</form>
<div class="grid grid-cols-3 gap-3 mb-4">
  <?php foreach ([['Pemasukan', $totals['income'], 'text-emerald-600'], ['Pengeluaran', $totals['expense'], 'text-red-600'], ['Selisih', $totals['net'], '']] as [$l, $v, $cl]): ?>
    <div class="bg-white rounded-lg p-4 shadow-sm"><div class="text-xs text-gray-500"><?= $l ?></div><div class="text-lg font-bold mt-1 <?= $cl ?>"><?= e(rupiah($v)) ?></div></div>
  <?php endforeach; ?>
</div>
<div class="grid lg:grid-cols-3 gap-3 mb-3">
  <div class="bg-white rounded-lg p-4 shadow-sm lg:col-span-2"><div class="font-semibold text-sm mb-2">Arus kas bulanan</div><div class="h-[270px]"><canvas id="chartCashflow"></canvas></div></div>
  <div class="bg-white rounded-lg p-4 shadow-sm"><div class="font-semibold text-sm mb-2">Pengeluaran per kategori</div><div class="h-[270px]"><canvas id="chartCategory"></canvas></div></div>
</div>
<div class="grid lg:grid-cols-3 gap-3">
  <div class="bg-white rounded-lg p-4 shadow-sm lg:col-span-2"><div class="font-semibold text-sm mb-2">Keuangan per proyek</div><div class="h-[240px]"><canvas id="chartProject"></canvas></div></div>
  <div class="bg-white rounded-lg p-4 shadow-sm"><div class="font-semibold text-sm mb-2">Status invoice</div><div class="h-[240px]"><canvas id="chartInvoice"></canvas></div></div>
</div>
