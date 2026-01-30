<?php
namespace App\Controllers\Client;

use App\Models\Property;

class PropertyController {
  public function show($slug) {
    $property = Property::findBySlug($slug);

    if (!$property) {
        http_response_code(404);
        echo "BĐS không tồn tại";
        return;
    }

    // 🔥 Tăng view + ghi log
    Property::increaseView($property['id']);

    require __DIR__ . '/../../../views/client/properties/show.php';
}

}
