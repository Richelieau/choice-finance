<div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-4">
  <?php foreach ([['Pemasukan ' . $month, rupiah($totals['income']), 'text-emerald-600'], ['Pengeluaran', rupiah($totals['expense']), 'text-red-600'], ['Saldo kas kecil', rupiah($petty), ''],
                  ['Tagihan belum dibayar', rupiah($unpaid), ''], ['Proses belum selesai', $open . ' item', '']] as [$l, $v, $cl]): ?>
    <div class="bg-white rounded-lg p-4 shadow-sm"><div class="text-xs text-gray-500"><?= e($l) ?></div><div class="text-lg font-bold mt-1 <?= $cl ?>"><?= e($v) ?></div></div>
  <?php endforeach; ?>
</div>
<div class="grid lg:grid-cols-3 gap-3 mb-4">
  <div class="bg-white rounded-lg p-4 shadow-sm lg:col-span-2"><div class="font-semibold text-sm mb-2">Pemasukan dan pengeluaran per bulan</div><div class="h-[260px]"><canvas id="chartCashflow"></canvas></div></div>
  <div class="bg-white rounded-lg p-4 shadow-sm"><div class="font-semibold text-sm mb-2">Pengeluaran per kategori (<?= e($month) ?>)</div><div class="h-[260px]"><canvas id="chartCategory"></canvas></div></div>
</div>
<div class="grid lg:grid-cols-3 gap-3">
  <div class="bg-white rounded-lg p-4 shadow-sm"><div class="font-semibold text-sm mb-2">Status tagihan</div><div class="h-[220px]"><canvas id="chartInvoice"></canvas></div></div>
  <div class="bg-white rounded-lg p-4 shadow-sm lg:col-span-2"><div class="font-semibold text-sm mb-2">Aktivitas terbaru</div>
    <table class="table table-sm mb-0"><tbody>
      <?php foreach (array_slice($recent, 0, 5) as $t): ?>
        <tr><td class="text-gray-500"><?= e(tgl($t->transaction_date)) ?></td><td><?= e($t->description) ?></td>
          <td class="text-end <?= $t->type === 'Masuk' ? 'text-emerald-600' : 'text-red-600' ?>"><?= $t->type === 'Masuk' ? '+' : '-' ?> <?= e(rupiah($t->amount)) ?></td></tr>
      <?php endforeach; ?>
    </tbody></table></div>
</div>
