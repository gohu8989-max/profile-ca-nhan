<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    /**
     * Tìm user theo email (dùng cho login)
     * JOIN roles để lấy role name (admin / staff / user)
     */
    public static function findByEmail($email)
    {
        $db = Database::getInstance();

        $stmt = $db->prepare("
            SELECT 
                u.id,
                u.full_name,
                u.email,
                u.password,
                u.status,
                r.name AS role
            FROM users u
            LEFT JOIN roles r ON u.role_id = r.id
            WHERE u.email = ?
              AND u.status = 'active'
            LIMIT 1
        ");

        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Kiểm tra mật khẩu
     */
    public static function verifyPassword($inputPassword, $hashedPassword)
    {
        return password_verify($inputPassword, $hashedPassword);
    }
}
