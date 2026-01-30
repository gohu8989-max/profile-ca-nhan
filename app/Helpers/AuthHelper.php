<?php
namespace App\Helpers;

class AuthHelper {

    public static function check() {
        return isset($_SESSION['user']);
    }

    public static function role($role) {
        return self::check() && $_SESSION['user']['role'] === $role;
    }

    public static function requireRole($role) {
        if (!self::role($role)) {
            http_response_code(403);
            exit('403 Forbidden');
        }
    }
}
