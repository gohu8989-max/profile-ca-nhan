<?php
namespace App\Controllers\Staff;

use App\Helpers\AuthHelper;

class ConsultationController {

    public function index() {
        // 🔒 CHẶN USER / ADMIN
        AuthHelper::requireRole('staff');

        echo "Danh sách tư vấn của staff";
    }
}
