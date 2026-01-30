<?php
namespace App\Models;

use App\Core\Database;

class Consultation {

    public static function create($data) {
        $db = Database::getInstance();

        $stmt = $db->prepare("
            INSERT INTO consultations
            (property_id, user_id, contact_name, contact_phone, contact_email, note)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data['property_id'],
            $data['user_id'],
            $data['contact_name'],
            $data['contact_phone'],
            $data['contact_email'],
            $data['note'],
        ]);
    }
}
