<?php
function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function rupiah(float|int|string|null $n): string { $n = (float)$n; return ($n < 0 ? '-' : '') . 'Rp' . number_format(abs($n), 0, ',', '.'); }
function tgl(?string $d): string {
    if (!$d) return '-';
    $b = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; $t = strtotime($d);
    return date('j', $t) . ' ' . $b[(int)date('n', $t) - 1] . ' ' . date('Y', $t);
}
function url(string $page, string $action = 'index', array $q = []): string { return 'index.php?' . http_build_query(['page' => $page, 'action' => $action] + $q); }
function csrf_token(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">'; }
function flash(?string $msg = null): ?string {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return null; }
    $m = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $m;
}
function pill(string $s): string {
    return match (true) {
        in_array($s, ['Lunas', 'Dibayar', 'Disetujui', 'Berjalan'], true) => 'bg-emerald-100 text-emerald-700',
        in_array($s, ['Menunggu', 'Belum dibayar', 'Sebagian', 'Diproses'], true) => 'bg-amber-100 text-amber-700',
        $s === 'Ditolak' => 'bg-red-100 text-red-700',
        default => 'bg-pink-100 text-pink-800',
    };
}
