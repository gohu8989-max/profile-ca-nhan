<?php
namespace App\Controllers\Client;

use App\Models\Consultation;

class ConsultationController {

    public function store() {
        $data = [
            'property_id'   => $_POST['property_id'] ?? null,
            'contact_name'  => trim($_POST['contact_name'] ?? ''),
            'contact_phone' => trim($_POST['contact_phone'] ?? ''),
            'contact_email' => trim($_POST['contact_email'] ?? ''),
            'note'          => trim($_POST['note'] ?? ''),
            'user_id'       => $_SESSION['user']['id'] ?? null,
        ];

        // Validate tối thiểu
        if (!$data['property_id'] || !$data['contact_name'] || !$data['contact_phone']) {
            http_response_code(400);
            echo "Thiếu thông tin bắt buộc";
            return;
        }

        Consultation::create($data);

        header('Location: ' . $_SERVER['HTTP_REFERER'] . '?sent=1');
        exit;
    }
}
