<?php
namespace App\Controllers\Admin;

use App\Helpers\AuthHelper;

class DashboardController {

    public function index() {
        // 🔒 CHẶN USER / STAFF
        AuthHelper::requireRole('admin');

        echo "Admin dashboard";
    }
}
