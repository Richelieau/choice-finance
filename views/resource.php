<?php if ($summary): ?>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
  <?php foreach ($summary as [$l, $v]): ?><div class="bg-white rounded-lg p-4 shadow-sm"><div class="text-xs text-gray-500"><?= e($l) ?></div><div class="text-lg font-bold mt-1"><?= e($v) ?></div></div><?php endforeach; ?>
</div>
<?php endif; ?>
<div class="flex gap-2 border-b border-pink-100 mb-3 overflow-x-auto">
  <?php foreach ($tabs as $t): ?><a href="<?= url($c['menu'], 'index', ['tab' => $t]) ?>" class="px-4 py-2 text-[13px] no-underline border-b-[3px] <?= $t === $tab ? 'border-[#d81b6a] text-[#d81b6a] font-bold' : 'border-transparent text-gray-500' ?>"><?= e($t) ?></a><?php endforeach; ?>
</div>
<?php if (!$items): ?><div class="text-center text-gray-500 py-10">Belum ada data. Tekan tombol + di kanan atas untuk menambah.</div><?php endif; ?>
<?php foreach ($items as $m): $r = ($c['row'])($m); $acts = $rowActions($m); ?>
  <div data-row class="grid grid-cols-[40px_1fr_auto] md:grid-cols-[46px_2fr_1fr_1fr_1fr_auto] items-center gap-3 bg-white rounded-md shadow-sm mb-2 min-h-[46px] pe-3 text-[13px]">
    <div class="bg-[#e48fbf] text-white self-stretch grid place-items-center rounded-l-md"><i class="bi bi-star-fill"></i></div>
    <div class="truncate"><?= e($r['title']) ?></div>
    <div class="hidden md:block text-gray-500 truncate"><?= e($r['tag'] ?? '') ?></div>
    <div class="hidden md:block truncate"><?= e($r['meta'] ?? '') ?></div>
    <div class="hidden md:block truncate">
      <?php if (!empty($r['status'])): ?><span class="px-2.5 py-1 rounded-full text-[11.5px] <?= pill($r['status']) ?>"><?= e($r['status']) ?></span>
      <?php else: ?><span class="<?= $r['amount_class'] ?? '' ?>"><?= e($r['amount'] ?? '') ?></span><?php endif; ?>
    </div>
    <div class="flex gap-2">
      <?php foreach ($acts as $a): ?>
        <form method="post" action="<?= url($c['menu'], 'act') ?>" data-prompt="<?= e($a['prompt'] ?? '') ?>" data-default="<?= e($a['default'] ?? '') ?>">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= $m->id ?>"><input type="hidden" name="do" value="<?= e($a['do']) ?>"><input type="hidden" name="value">
          <button class="cf-ic" title="<?= e($a['label']) ?>"><i class="bi bi-<?= $a['icon'] ?>"></i></button></form>
      <?php endforeach; ?>
      <button class="cf-ic" title="Ubah" data-edit='<?= e(json_encode($m->toArray())) ?>' data-bs-toggle="modal" data-bs-target="#formModal"><i class="bi bi-pencil"></i></button>
      <form method="post" action="<?= url($c['menu'], 'delete') ?>" data-confirm="Hapus data ini?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $m->id ?>"><button class="cf-ic" title="Hapus"><i class="bi bi-trash"></i></button></form>
    </div>
  </div>
<?php endforeach; ?>

<div class="modal fade" id="formModal" tabindex="-1"><div class="modal-dialog"><form class="modal-content" method="post" action="<?= url($c['menu'], 'save') ?>">
  <div class="modal-header"><h5 class="modal-title" id="formTitle">Tambah data</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><?= csrf_field() ?><input type="hidden" name="id" value="">
    <?php foreach ($c['fields'] as $f): [$name, $label, $type] = $f; ?>
      <div class="mb-3"><label class="form-label small text-secondary"><?= e($label) ?></label>
      <?php if ($type === 'select' || $type === 'fk'): ?>
        <select class="form-select" name="<?= $name ?>"><?php if ($type === 'fk'): ?><option value="">-</option><?php endif; ?>
          <?php foreach ($f[3] as $val => $lab): ?><option value="<?= e($val) ?>"><?= e($lab) ?></option><?php endforeach; ?></select>
      <?php else: ?><input class="form-control" name="<?= $name ?>" type="<?= $type ?>" <?= $type === 'number' ? 'min="0" step="any"' : '' ?> <?= in_array($type, ['text', 'number', 'date'], true) && $name !== 'evidence' && $name !== 'supporting_document' ? 'required' : '' ?>><?php endif; ?></div>
    <?php endforeach; ?>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal">Batal</button><button class="btn text-white rounded-pill" style="background:#d81b6a">Simpan</button></div>
</form></div></div>
