<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\Admin;

class AuthController extends Controller
{
    public function login(): void
    {
        $errors = [];
        $form = [
            'username' => trim((string) $this->request()->input('username', '')),
        ];

        if ($this->request()->isPost()) {
            if (!$this->csrfIsValid()) {
                $errors['form'] = 'Your session expired. Please refresh the page and try again.';
            } else {
                $password = (string) $this->request()->input('password', '');
                $validator = (new Validator())
                    ->required('username', $form['username'], 'Username is required.')
                    ->required('password', $password, 'Password is required.');

                $errors = $validator->errors();

                if ($errors === []) {
                    $adminModel = new Admin($this->app);
                    $admin = $adminModel->findByUsername($form['username']);

                    if ($admin === null || !password_verify($password, (string) $admin['password'])) {
                        $errors['form'] = 'Invalid administrator credentials.';
                    } else {
                        Auth::loginAdmin($admin);
                        Session::flash('message', [
                            'type' => 'success',
                            'text' => 'Administrator login successful.',
                        ]);
                        $this->redirect(base_url('admin/index.php'));
                    }
                }
            }
        }

        $this->render('admin/auth/login', [
            'title' => 'Admin Login',
            'errors' => $errors,
            'form' => $form,
        ], 'admin');
    }

    public function logout(): void
    {
        Auth::logoutAdmin();
        Session::flash('message', [
            'type' => 'success',
            'text' => 'Administrator session ended successfully.',
        ]);

        $this->redirect(base_url('admin/login.php'));
    }
}
