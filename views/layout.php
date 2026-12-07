<?php use App\Core\Menu; ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'CHOICE Finance') ?> | CHOICE Finance</title>
<!-- Bootstrap: form, tombol, modal -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<!-- Tailwind: tata letak & gaya khusus. Preflight dimatikan supaya tidak bentrok dengan Bootstrap. -->
<script src="https://cdn.tailwindcss.com"></script>
<script>tailwind.config = { corePlugins: { preflight: false } }</script>
<link href="assets/app.css" rel="stylesheet">
</head>
<body class="cf-body">
<div class="cf-app flex w-full max-w-[1240px] mx-auto overflow-hidden rounded-[22px] bg-[#fffaf7] shadow-2xl">
  <aside class="cf-side flex flex-col shrink-0 w-[220px] text-white py-6">
    <div class="text-center font-bold mb-8">CHOICE Finance</div>
    <nav class="flex flex-col gap-0.5 flex-1">
      <?php foreach (Menu::ITEMS as $key => [$label, $ico]): if (!$user->checkPermission($key)) continue; $on = ($page ?? '') === $key; ?>
        <a href="<?= url($key) ?>" class="flex items-center gap-3 py-2.5 pl-5 text-[13px] no-underline <?= $on ? 'bg-[#fffaf7] text-[#d81b6a] font-bold rounded-l-full ml-3 pl-3' : 'text-pink-100 hover:text-white' ?>">
          <i class="bi bi-<?= $ico ?>"></i><span><?= e($label) ?></span></a>
      <?php endforeach; ?>
    </nav>
    <div class="px-5 text-[13px]"><a href="<?= url('auth', 'logout') ?>" class="text-white no-underline"><i class="bi bi-box-arrow-left me-2"></i>Sign Out</a></div>
  </aside>
  <main class="flex-1 min-w-0 flex flex-col">
    <header class="flex items-center gap-4 bg-white px-6 h-16 shrink-0">
      <label class="flex items-center gap-2 flex-1 text-gray-500"><i class="bi bi-search"></i>
        <input id="q" class="border-0 outline-none w-full bg-transparent" placeholder="Cari di <?= e($title ?? '') ?>"></label>
      <div class="flex items-center gap-2 text-[13px]"><span class="w-9 h-9 rounded-full bg-pink-200 text-[#b5084f] font-bold grid place-items-center"><?= e(substr($user->name, 0, 1)) ?></span><span class="hidden md:inline">Halo, <?= e($user->name) ?>!</span></div>
      <?php if (!empty($canAdd)): ?><button class="w-9 h-9 rounded-full bg-[#d81b6a] text-white border-0 shadow-lg" id="btnAdd" data-bs-toggle="modal" data-bs-target="#formModal" title="Tambah"><i class="bi bi-plus-lg"></i></button><?php endif; ?>
    </header>
    <div class="flex-1 overflow-auto p-5">
      <?php if ($m = flash()): ?><div class="alert alert-success py-2"><?= e($m) ?></div><?php endif; ?>
      <?= $content ?>
    </div>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<?php if (!empty($charts)): ?><script>window.CHARTS = <?= json_encode($charts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;</script><?php endif; ?>
<script src="assets/app.js"></script>
</body>
</html>
