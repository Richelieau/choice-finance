<?php
namespace App\Models;

use App\Core\{Auth, Database, Model};

class PettyCash extends Model
{
    protected static string $table = 'petty_cash';
    protected static array $fillable = ['opening_balance', 'updated_at'];

    public static function current(): self { return self::all('id ASC')[0]; }

    /** Saldo = dana awal + semua transaksi bersumber "Kas kecil" (satu sumber data, tidak dobel). */
    public function calculateBalance(): float
    {
        $st = Database::pdo()->query("SELECT COALESCE(SUM(CASE WHEN type='Masuk' THEN amount ELSE -amount END),0) s FROM transactions WHERE funding_source='Kas kecil'");
        return (float)$this->opening_balance + (float)$st->fetch()['s'];
    }
    public function addFunds(float $amount): Transaction
    {
        $t = new Transaction(['transaction_date' => date('Y-m-d'), 'type' => 'Masuk', 'category' => 'Penambahan kas', 'description' => 'Tambah dana kas kecil',
            'amount' => $amount, 'funding_source' => 'Kas kecil', 'user_id' => Auth::user()?->id]);
        $t->save();
        return $t;
    }
}
