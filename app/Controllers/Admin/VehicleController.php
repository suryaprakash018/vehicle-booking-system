<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Vehicle;
use PDOException;

class VehicleController extends Controller
{
    public function index(): void
    {
        $vehicleModel = new Vehicle($this->app);
        $errors = [];
        $filters = [
            'search' => trim((string) $this->request()->query('search', '')),
            'type' => trim((string) $this->request()->query('type', '')),
            'availability' => trim((string) $this->request()->query('availability', '')),
        ];

        $form = [
            'id' => 0,
            'name' => '',
            'brand' => '',
            'vehicle_no' => '',
            'type' => '',
            'seats' => 4,
            'price_per_day' => 1000,
            'availability_status' => 'Available',
            'description' => '',
        ];

        $editId = (int) $this->request()->query('edit', 0);

        if ($editId > 0) {
            $editingVehicle = $vehicleModel->findById($editId);

            if ($editingVehicle !== null) {
                $form = [
                    'id' => (int) $editingVehicle['id'],
                    'name' => (string) $editingVehicle['name'],
                    'brand' => (string) $editingVehicle['brand'],
                    'vehicle_no' => (string) $editingVehicle['vehicle_no'],
                    'type' => (string) $editingVehicle['type'],
                    'seats' => (int) $editingVehicle['seats'],
                    'price_per_day' => (int) $editingVehicle['price_per_day'],
                    'availability_status' => (string) $editingVehicle['availability_status'],
                    'description' => (string) $editingVehicle['description'],
                ];
            }
        }

        if ($this->request()->isPost()) {
            if (!$this->csrfIsValid()) {
                $errors['form'] = 'Your session expired. Please refresh the page and try again.';
            } else {
                $action = (string) $this->request()->input('action', 'save');

                if ($action === 'delete') {
                    $vehicleId = (int) $this->request()->input('vehicle_id', 0);

                    if ($vehicleId > 0) {
                        $vehicleModel->delete($vehicleId);
                        Session::flash('message', [
                            'type' => 'success',
                            'text' => 'Vehicle record deleted successfully.',
                        ]);
                    }

                    $this->redirect(base_url('admin/vehicles.php'));
                }

                $form = [
                    'id' => (int) $this->request()->input('vehicle_id', 0),
                    'name' => trim((string) $this->request()->input('name', '')),
                    'brand' => trim((string) $this->request()->input('brand', '')),
                    'vehicle_no' => trim((string) $this->request()->input('vehicle_no', '')),
                    'type' => trim((string) $this->request()->input('type', '')),
                    'seats' => (int) $this->request()->input('seats', 0),
                    'price_per_day' => (int) $this->request()->input('price_per_day', 0),
                    'availability_status' => trim((string) $this->request()->input('availability_status', 'Available')),
                    'description' => trim((string) $this->request()->input('description', '')),
                ];

                $validator = (new Validator())
                    ->required('name', $form['name'], 'Vehicle name is required.')
                    ->required('brand', $form['brand'], 'Brand name is required.')
                    ->required('vehicle_no', $form['vehicle_no'], 'Vehicle number is required.')
                    ->required('type', $form['type'], 'Vehicle type is required.')
                    ->numericMin('seats', $form['seats'], 1, 'Seat count should be at least 1.')
                    ->numericMin('price_per_day', $form['price_per_day'], 1, 'Price per day should be at least 1.')
                    ->in('availability_status', $form['availability_status'], availability_options(), 'Please choose a valid availability status.');

                $errors = $validator->errors();

                if ($errors === []) {
                    $payload = [
                        'name' => $form['name'],
                        'brand' => $form['brand'],
                        'vehicle_no' => $form['vehicle_no'],
                        'type' => $form['type'],
                        'seats' => $form['seats'],
                        'price_per_day' => $form['price_per_day'],
                        'availability_status' => $form['availability_status'],
                        'description' => $form['description'],
                    ];

                    try {
                        if ($form['id'] > 0) {
                            $vehicleModel->update($form['id'], $payload);
                            $savedVehicleId = $form['id'];
                            $message = 'Vehicle details updated successfully.';
                        } else {
                            $savedVehicleId = $vehicleModel->create($payload);
                            $message = 'Vehicle added successfully.';
                        }

                        $vehicleModel->syncAvailabilityStatus($savedVehicleId);

                        Session::flash('message', [
                            'type' => 'success',
                            'text' => $message,
                        ]);
                        $this->redirect(base_url('admin/vehicles.php'));
                    } catch (PDOException $exception) {
                        if (str_contains(strtolower($exception->getMessage()), 'vehicle_no')) {
                            $errors['vehicle_no'] = 'Vehicle number must be unique.';
                        } else {
                            $errors['form'] = 'The vehicle record could not be saved. Please try again.';
                        }
                    }
                }
            }
        }

        $this->render('admin/vehicles/index', [
            'title' => 'Manage Vehicles',
            'vehicles' => $vehicleModel->search($filters),
            'types' => $vehicleModel->getTypes(),
            'filters' => $filters,
            'form' => $form,
            'errors' => $errors,
        ], 'admin');
    }
}
