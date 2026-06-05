<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;

class HomeController extends Controller
{
    public function index(): void
    {
        $vehicleModel = new Vehicle($this->app);
        $bookingModel = new Booking($this->app);
        $userModel = new User($this->app);
        $priceRange = trim((string) $this->request()->query('price_range', ''));
        $priceBounds = price_range_bounds($priceRange);
        $filters = [
            'search' => trim((string) $this->request()->query('search', '')),
            'type' => trim((string) $this->request()->query('type', '')),
            'availability' => trim((string) $this->request()->query('availability', 'Available')),
            'price_range' => $priceRange,
            'min_price' => $priceBounds['min'],
            'max_price' => $priceBounds['max'],
        ];

        $this->render('home/index', [
            'title' => 'Modern Vehicle Booking Platform',
            'featuredVehicles' => array_slice($vehicleModel->search($filters), 0, 6),
            'types' => $vehicleModel->getTypes(),
            'filters' => $filters,
            'vehicleCount' => $vehicleModel->countAll(),
            'bookingCount' => $bookingModel->countAll(),
            'userCount' => $userModel->countAll(),
        ]);
    }
}
