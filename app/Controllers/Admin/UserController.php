<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index(): void
    {
        $userModel = new User($this->app);

        $this->render('admin/users/index', [
            'title' => 'User Accounts',
            'users' => $userModel->getAllWithBookingCounts(),
        ], 'admin');
    }
}
