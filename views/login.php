<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk | CHOICE Finance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script><script>tailwind.config = { corePlugins: { preflight: false } }</script>
<link href="assets/app.css" rel="stylesheet"></head>
<body class="cf-body">
<form method="post" class="bg-white rounded-3xl shadow-2xl p-8 w-full max-w-[380px] mx-auto">
  <h1 class="text-2xl font-bold text-[#d81b6a] mb-1">CHOICE Finance</h1>
  <p class="text-gray-500 text-sm mb-5">Internal Finance Management System</p>
  <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" value="aira@choice.id" required>
  <label class="form-label">Kata sandi</label><input class="form-control mb-4" type="password" name="password" required>
  <button class="btn w-100 text-white rounded-pill" style="background:#d81b6a">Masuk</button>
  <p class="text-xs text-gray-400 mt-4 mb-0">Akun contoh (kata sandi <b>password123</b>): aira@choice.id, hadi@choice.id, syarif@choice.id</p>
</form>
</body></html>
