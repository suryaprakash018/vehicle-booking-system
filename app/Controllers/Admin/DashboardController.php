<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;

class DashboardController extends Controller
{
    public function index(): void
    {
        $vehicleModel = new Vehicle($this->app);
        $bookingModel = new Booking($this->app);
        $userModel = new User($this->app);

        $this->render('admin/dashboard/index', [
            'title' => 'Admin Dashboard',
            'vehicleCount' => $vehicleModel->countAll(),
            'bookingCount' => $bookingModel->countAll(),
            'pendingCount' => $bookingModel->countByStatuses(['Pending']),
            'confirmedCount' => $bookingModel->countByStatuses(['Confirmed', 'Approved']),
            'userCount' => $userModel->countAll(),
            'recentBookings' => $bookingModel->getRecent(6),
        ], 'admin');
    }
}
