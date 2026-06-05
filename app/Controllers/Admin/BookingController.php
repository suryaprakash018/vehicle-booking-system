<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Booking;
use App\Models\Vehicle;

class BookingController extends Controller
{
    public function index(): void
    {
        $bookingModel = new Booking($this->app);
        $vehicleModel = new Vehicle($this->app);
        $errors = [];
        $filters = [
            'status' => trim((string) $this->request()->query('status', '')),
            'search' => trim((string) $this->request()->query('search', '')),
        ];

        if ($this->request()->isPost()) {
            if (!$this->csrfIsValid()) {
                $errors['form'] = 'Your session expired. Please refresh the page and try again.';
            } else {
                $bookingId = (int) $this->request()->input('booking_id', 0);
                $status = trim((string) $this->request()->input('status', ''));

                $validator = (new Validator())
                    ->numericMin('booking_id', $bookingId, 1, 'Invalid booking selection.')
                    ->in('status', $status, booking_status_options(), 'Please choose a valid booking status.');

                $errors = $validator->errors();
                $booking = $errors === [] ? $bookingModel->findById($bookingId) : null;

                if ($errors === [] && $booking === null) {
                    $errors['form'] = 'The selected booking no longer exists.';
                }

                if ($errors === []) {
                    $bookingModel->updateStatus($bookingId, $status);
                    $vehicleModel->syncAvailabilityStatus((int) $booking['vehicle_id']);
                    Session::flash('message', [
                        'type' => 'success',
                        'text' => 'Booking status updated successfully.',
                    ]);
                    $this->redirect(base_url('admin/bookings.php'));
                }
            }
        }

        $this->render('admin/bookings/index', [
            'title' => 'Manage Bookings',
            'bookings' => $bookingModel->getAllForAdmin($filters),
            'filters' => $filters,
            'errors' => $errors,
        ], 'admin');
    }
}
