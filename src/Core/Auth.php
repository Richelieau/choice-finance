<?php
namespace App\Core;

use App\Models\User;

final class Auth
{
    private static ?User $user = null;
    public static function user(): ?User
    {
        if (self::$user === null && isset($_SESSION['uid'])) self::$user = User::find((int)$_SESSION['uid']);
        return self::$user;
    }
    public static function check(): bool { return self::user() !== null; }
}
