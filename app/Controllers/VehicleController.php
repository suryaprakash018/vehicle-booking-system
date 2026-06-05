<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Vehicle;

class VehicleController extends Controller
{
    public function index(): void
    {
        $vehicleModel = new Vehicle($this->app);
        $priceRange = trim((string) $this->request()->query('price_range', ''));
        $priceBounds = price_range_bounds($priceRange);
        $filters = [
            'search' => trim((string) $this->request()->query('search', '')),
            'type' => trim((string) $this->request()->query('type', '')),
            'availability' => trim((string) $this->request()->query('availability', '')),
            'price_range' => $priceRange,
            'min_price' => $priceBounds['min'],
            'max_price' => $priceBounds['max'],
        ];

        $this->render('vehicles/index', [
            'title' => 'Browse Vehicles',
            'vehicles' => $vehicleModel->search($filters),
            'types' => $vehicleModel->getTypes(),
            'filters' => $filters,
        ]);
    }
}
