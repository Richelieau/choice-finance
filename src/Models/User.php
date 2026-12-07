<?php
namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected static string $table = 'users';
    protected static array $fillable = ['name', 'email', 'password', 'role_id'];

    public static function attempt(string $email, string $password): ?self
    {
        $u = self::where('email = ?', [$email])[0] ?? null;
        return $u && password_verify($password, $u->password) ? $u : null;
    }
    public function login(): void { session_regenerate_id(true); $_SESSION['uid'] = $this->id; }
    public function logout(): void { session_destroy(); }
    public function role(): ?Role { return Role::find((int)$this->role_id); }
    public function checkPermission(string $menu): bool { return in_array($menu, Role::MENUS[(int)$this->role_id] ?? [], true); }
    public function canApprove(): bool { return (int)$this->role_id === Role::DIRECTOR; }
}
