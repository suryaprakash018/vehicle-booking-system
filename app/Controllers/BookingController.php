<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Booking;
use App\Models\Vehicle;

class BookingController extends Controller
{
    public function create(): void
    {
        $vehicleId = (int) $this->request()->query('vehicle_id', 0);
        $vehicleModel = new Vehicle($this->app);
        $bookingModel = new Booking($this->app);
        $vehicle = $vehicleModel->findById($vehicleId);

        if ($vehicle === null) {
            Session::flash('message', [
                'type' => 'warning',
                'text' => 'The selected vehicle could not be found.',
            ]);
            $this->redirect(base_url('vehicles.php'));
        }

        $errors = [];
        $form = [
            'pickup_date' => trim((string) $this->request()->input('pickup_date', '')),
            'return_date' => trim((string) $this->request()->input('return_date', '')),
            'pickup_location' => trim((string) $this->request()->input('pickup_location', '')),
            'message' => trim((string) $this->request()->input('message', '')),
        ];

        if ($this->request()->isPost()) {
            if (!$this->csrfIsValid()) {
                $errors['form'] = 'Your session expired. Please refresh the page and submit again.';
            } else {
                $validator = (new Validator())
                    ->required('pickup_date', $form['pickup_date'], 'Pickup date is required.')
                    ->date('pickup_date', $form['pickup_date'], 'Pickup date must be valid.')
                    ->notPastDate('pickup_date', $form['pickup_date'], 'Past bookings are not allowed.')
                    ->required('return_date', $form['return_date'], 'Return date is required.')
                    ->date('return_date', $form['return_date'], 'Return date must be valid.')
                    ->afterOrEqual('return_date', $form['return_date'], $form['pickup_date'], 'Return date must be after or equal to the pickup date.')
                    ->required('pickup_location', $form['pickup_location'], 'Pickup location is required.')
                    ->minLength('pickup_location', $form['pickup_location'], 3, 'Pickup location should be at least 3 characters.');

                $errors = $validator->errors();

                $availabilityStatus = strtolower(trim((string) $vehicle['availability_status']));

                if ($errors === [] && $availabilityStatus !== 'available') {
                    $errors['form'] = $availabilityStatus === 'maintenance'
                        ? 'This vehicle is under maintenance and cannot be booked right now.'
                        : 'This vehicle is not currently available for a new booking request.';
                }

                if ($errors === [] && $bookingModel->hasConflict($vehicleId, $form['pickup_date'], $form['return_date'])) {
                    $errors['form'] = 'This vehicle already has a pending or confirmed booking for the selected dates.';
                }

                if ($errors === []) {
                    $totalDays = (int) (((strtotime($form['return_date']) - strtotime($form['pickup_date'])) / 86400) + 1);
                    $totalDays = max(1, $totalDays);
                    $totalAmount = $totalDays * (int) $vehicle['price_per_day'];
                    $user = current_user();

                    $bookingModel->create([
                        'user_id' => (int) $user['id'],
                        'vehicle_id' => $vehicleId,
                        'pickup_date' => $form['pickup_date'],
                        'return_date' => $form['return_date'],
                        'pickup_location' => $form['pickup_location'],
                        'total_days' => $totalDays,
                        'total_amount' => $totalAmount,
                        'status' => 'Pending',
                        'message' => $form['message'],
                    ]);
                    $vehicleModel->syncAvailabilityStatus($vehicleId);

                    Session::flash('message', [
                        'type' => 'success',
                        'text' => 'Your booking request has been submitted and is now pending review.',
                    ]);
                    $this->redirect(base_url('my_bookings.php'));
                }
            }
        }

        $this->render('bookings/create', [
            'title' => 'Book Vehicle',
            'vehicle' => $vehicle,
            'form' => $form,
            'errors' => $errors,
            'todayDate' => date('Y-m-d'),
        ]);
    }
}
