<?php
namespace App\Core;

/** Kelas dasar semua model: CRUD generik + akses atribut. Turunan cukup isi $table dan $fillable. */
abstract class Model
{
    protected static string $table = '';
    protected static array $fillable = [];
    protected array $attributes = [];

    public function __construct(array $attributes = []) { $this->attributes = $attributes; }
    public function __get(string $k): mixed { return $this->attributes[$k] ?? null; }
    public function __set(string $k, mixed $v): void { $this->attributes[$k] = $v; }
    public function toArray(): array { return $this->attributes; }

    public static function query(string $sql, array $params = []): array
    {
        $st = Database::pdo()->prepare($sql);
        $st->execute($params);
        return array_map(fn(array $r) => new static($r), $st->fetchAll());
    }
    public static function all(string $order = 'id DESC'): array { return static::where('1=1', [], $order); }
    public static function where(string $cond, array $params = [], string $order = 'id DESC'): array
    {
        return static::query('SELECT * FROM ' . static::$table . " WHERE $cond ORDER BY $order", $params);
    }
    public static function find(int $id): ?static { return static::query('SELECT * FROM ' . static::$table . ' WHERE id = ?', [$id])[0] ?? null; }

    public function fill(array $data): static
    {
        foreach (static::$fillable as $f) if (array_key_exists($f, $data)) $this->attributes[$f] = $data[$f];
        return $this;
    }
    public function save(): void
    {
        $pdo = Database::pdo();
        $data = array_intersect_key($this->attributes, array_flip(static::$fillable));
        if ($this->id) {
            $set = implode(', ', array_map(fn($k) => "$k = :$k", array_keys($data)));
            $data['id'] = $this->id;
            $pdo->prepare('UPDATE ' . static::$table . " SET $set WHERE id = :id")->execute($data);
        } else {
            $cols = implode(', ', array_keys($data));
            $ph = implode(', ', array_map(fn($k) => ":$k", array_keys($data)));
            $pdo->prepare('INSERT INTO ' . static::$table . " ($cols) VALUES ($ph)")->execute($data);
            $this->attributes['id'] = (int)$pdo->lastInsertId();
        }
    }
    public function delete(): void { Database::pdo()->prepare('DELETE FROM ' . static::$table . ' WHERE id = ?')->execute([$this->id]); }
}
