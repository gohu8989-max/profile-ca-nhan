<?php
namespace App\Controllers\Client;

use App\Models\Property;

class HomeController {
    public function index() {
        $filters = [
    'price_min'  => $_GET['price_min'] ?? null,
    'price_max'  => $_GET['price_max'] ?? null,
    'area_min'   => $_GET['area_min'] ?? null,
    'area_max'   => $_GET['area_max'] ?? null,
    'location_id'=> $_GET['location_id'] ?? null,
];

$properties = Property::filter($filters);

        require __DIR__ . '/../../../views/client/properties/index.php';
    }
}
