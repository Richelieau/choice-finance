<?php
namespace App\Services;

use App\Core\Database;

/** Menyiapkan data ringkasan & chart (dipakai Dashboard dan Reports). */
final class ChartService
{
    private static function rows(string $sql, array $p = []): array
    {
        $st = Database::pdo()->prepare($sql); $st->execute($p); return $st->fetchAll();
    }
    private static function monthCond(?string $m): array
    {
        return $m ? ["AND strftime('%Y-%m', transaction_date) = ?", [$m]] : ['', []];
    }

    public static function months(): array
    {
        return array_column(self::rows("SELECT DISTINCT strftime('%Y-%m', transaction_date) m FROM transactions ORDER BY m DESC"), 'm');
    }
    public static function totals(?string $month = null): array
    {
        [$c, $p] = self::monthCond($month);
        $r = self::rows("SELECT COALESCE(SUM(CASE WHEN type='Masuk' THEN amount END),0) i, COALESCE(SUM(CASE WHEN type='Keluar' THEN amount END),0) o FROM transactions WHERE 1=1 $c", $p)[0];
        return ['income' => (float)$r['i'], 'expense' => (float)$r['o'], 'net' => (float)$r['i'] - (float)$r['o']];
    }
    public static function cashflow(): array
    {
        $r = self::rows("SELECT strftime('%Y-%m', transaction_date) m, SUM(CASE WHEN type='Masuk' THEN amount ELSE 0 END) i, SUM(CASE WHEN type='Keluar' THEN amount ELSE 0 END) o FROM transactions GROUP BY m ORDER BY m");
        return ['labels' => array_column($r, 'm'), 'income' => array_map('floatval', array_column($r, 'i')), 'expense' => array_map('floatval', array_column($r, 'o')),
            'net' => array_map(fn($x) => (float)$x['i'] - (float)$x['o'], $r)];
    }
    public static function expenseByCategory(?string $month = null): array
    {
        [$c, $p] = self::monthCond($month);
        $r = self::rows("SELECT category, SUM(amount) s FROM transactions WHERE type='Keluar' $c GROUP BY category ORDER BY s DESC", $p);
        return ['labels' => array_column($r, 'category'), 'values' => array_map('floatval', array_column($r, 's'))];
    }
    public static function invoiceStatus(): array
    {
        $r = self::rows('SELECT status, SUM(total_amount) s FROM invoices GROUP BY status');
        return ['labels' => array_column($r, 'status'), 'values' => array_map('floatval', array_column($r, 's'))];
    }
    public static function projects(): array
    {
        $r = self::rows("SELECT project_name n, contract_value c, received_funds r, (SELECT COALESCE(SUM(amount),0) FROM transactions t WHERE t.project_id = p.id AND t.type='Keluar') e FROM projects p");
        return ['labels' => array_column($r, 'n'), 'contract' => array_map('floatval', array_column($r, 'c')), 'received' => array_map('floatval', array_column($r, 'r')), 'expense' => array_map('floatval', array_column($r, 'e'))];
    }
}
