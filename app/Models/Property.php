<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Property {

    // =========================
    // Lấy danh sách BĐS
    // =========================
    public static function getAll() {
        $db = Database::getInstance();
        $stmt = $db->query("
            SELECT id, title, price, area, slug
            FROM properties
            WHERE deleted_at IS NULL
            ORDER BY created_at DESC
            LIMIT 10
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // =========================
    // Lấy chi tiết BĐS theo slug
    // =========================
    public static function findBySlug($slug) {
        $db = Database::getInstance();
        $stmt = $db->prepare("
            SELECT p.*, c.name AS category_name, l.name AS location_name
            FROM properties p
            LEFT JOIN categories c ON p.category_id = c.id
            LEFT JOIN locations l ON p.location_id = l.id
            WHERE p.slug = ? AND p.deleted_at IS NULL
            LIMIT 1
        ");
        $stmt->execute([$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

        // =========================
    // Tăng lượt xem + ghi log
    // =========================
    public static function increaseView($propertyId) {
        $db = Database::getInstance();

        // Lấy IP + user agent
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $agent = $_SERVER['HTTP_USER_AGENT'] ?? '';

        // Kiểm tra trong 10 phút gần nhất đã xem chưa
        $check = $db->prepare("
            SELECT id FROM view_logs
            WHERE property_id = ?
              AND ip_address = ?
              AND created_at >= (NOW() - INTERVAL 10 MINUTE)
            LIMIT 1
        ");
        $check->execute([$propertyId, $ip]);

        

        // 1. Tăng views
        $db->prepare("
            UPDATE properties
            SET views = views + 1
            WHERE id = ?
        ")->execute([$propertyId]);

        // 2. Ghi log
        $db->prepare("
            INSERT INTO view_logs (property_id, ip_address, user_agent)
            VALUES (?, ?, ?)
        ")->execute([$propertyId, $ip, $agent]);
    }
// =========================
// Filter BĐS (giá, diện tích, khu vực)
// =========================
public static function filter($filters = []) {
    $db = Database::getInstance();

    $sql = "
        SELECT p.*, l.name AS location_name
        FROM properties p
        LEFT JOIN locations l ON p.location_id = l.id
        WHERE p.deleted_at IS NULL
    ";

    $params = [];

    // Giá
    if (!empty($filters['price_min'])) {
        $sql .= " AND p.price >= ?";
        $params[] = $filters['price_min'];
    }

    if (!empty($filters['price_max'])) {
        $sql .= " AND p.price <= ?";
        $params[] = $filters['price_max'];
    }

    // Diện tích
    if (!empty($filters['area_min'])) {
        $sql .= " AND p.area >= ?";
        $params[] = $filters['area_min'];
    }

    if (!empty($filters['area_max'])) {
        $sql .= " AND p.area <= ?";
        $params[] = $filters['area_max'];
    }

    // Khu vực
    if (!empty($filters['location_id'])) {
        $sql .= " AND p.location_id = ?";
        $params[] = $filters['location_id'];
    }

    $sql .= " ORDER BY p.created_at DESC";

    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
