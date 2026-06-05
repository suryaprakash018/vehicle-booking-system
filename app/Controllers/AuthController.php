<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Core\Validator;
use App\Models\User;

class AuthController extends Controller
{
    public function login(): void
    {
        $errors = [];
        $form = [
            'email' => trim((string) $this->request()->input('email', '')),
        ];

        if ($this->request()->isPost()) {
            if (!$this->csrfIsValid()) {
                $errors['form'] = 'Your session expired. Please refresh the page and try again.';
            } else {
                $password = (string) $this->request()->input('password', '');
                $validator = (new Validator())
                    ->required('email', $form['email'], 'Email address is required.')
                    ->email('email', $form['email'], 'Please enter a valid email address.')
                    ->required('password', $password, 'Password is required.');

                $errors = $validator->errors();

                if ($errors === []) {
                    $userModel = new User($this->app);
                    $user = $userModel->findByEmail(strtolower($form['email']));

                    if ($user === null || !password_verify($password, (string) $user['password'])) {
                        $errors['form'] = 'Invalid email or password.';
                    } else {
                        Auth::loginUser($user);
                        Session::flash('message', [
                            'type' => 'success',
                            'text' => 'Welcome back. Your account dashboard is ready.',
                        ]);
                        $this->redirect(base_url('my_bookings.php'));
                    }
                }
            }
        }

        $this->render('auth/login', [
            'title' => 'User Login',
            'errors' => $errors,
            'form' => $form,
        ]);
    }

    public function register(): void
    {
        $errors = [];
        $form = [
            'name' => trim((string) $this->request()->input('name', '')),
            'email' => trim((string) $this->request()->input('email', '')),
            'phone' => trim((string) $this->request()->input('phone', '')),
        ];

        if ($this->request()->isPost()) {
            if (!$this->csrfIsValid()) {
                $errors['form'] = 'Your session expired. Please refresh the page and try again.';
            } else {
                $password = (string) $this->request()->input('password', '');
                $validator = (new Validator())
                    ->required('name', $form['name'], 'Full name is required.')
                    ->minLength('name', $form['name'], 3, 'Full name should be at least 3 characters.')
                    ->required('email', $form['email'], 'Email address is required.')
                    ->email('email', $form['email'], 'Please enter a valid email address.')
                    ->required('phone', $form['phone'], 'Phone number is required.')
                    ->regex('phone', $form['phone'], '/^[0-9+\-\s]{7,20}$/', 'Please enter a valid phone number.')
                    ->required('password', $password, 'Password is required.')
                    ->minLength('password', $password, 6, 'Password should be at least 6 characters.');

                $errors = $validator->errors();
                $userModel = new User($this->app);

                if ($errors === [] && $userModel->findByEmail(strtolower($form['email'])) !== null) {
                    $errors['email'] = 'An account already exists with this email address.';
                }

                if ($errors === []) {
                    $userModel->create([
                        'name' => $form['name'],
                        'email' => strtolower($form['email']),
                        'phone' => $form['phone'],
                        'password' => password_hash($password, PASSWORD_DEFAULT),
                    ]);

                    Session::flash('message', [
                        'type' => 'success',
                        'text' => 'Registration successful. Please sign in to continue.',
                    ]);
                    $this->redirect(base_url('login.php'));
                }
            }
        }

        $this->render('auth/register', [
            'title' => 'Create Account',
            'errors' => $errors,
            'form' => $form,
        ]);
    }

    public function logout(): void
    {
        Auth::logoutUser();
        Session::flash('message', [
            'type' => 'success',
            'text' => 'You have been logged out successfully.',
        ]);

        $this->redirect(base_url('index.php'));
    }
}
