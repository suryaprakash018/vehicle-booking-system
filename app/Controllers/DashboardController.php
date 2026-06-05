<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index(): void
    {
        $bookingModel = new Booking($this->app);
        $user = current_user();

        $this->render('dashboard/index', [
            'title' => 'My Booking Dashboard',
            'bookings' => $bookingModel->getByUserId((int) $user['id']),
            'summary' => $bookingModel->getUserSummary((int) $user['id']),
        ]);
    }
}
