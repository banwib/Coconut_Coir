<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $helpers = ['form'];
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if (session()->get('user_id')) {
            return redirect()->to(session()->get('user_role') === 'admin' ? '/admin/dashboard' : '/');
        }

        $error = session()->getFlashdata('error');
        return view('auth/login', [
            'title' => 'Login',
            'error' => $error,
        ]);
    }

    public function processLogin()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if (! $email || ! $password) {
            return redirect()->back()->withInput()->with('error', 'Email and password are required.');
        }

        $user = $this->userModel->getByEmail($email);
        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }

        if ((int) $user['is_active'] !== 1) {
            return redirect()->back()->withInput()->with('error', 'This account is disabled. Please contact support.');
        }

        if (! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
        }

        session()->set([
            'user_id'   => $user['id'],
            'user_name' => $user['name'],
            'user_role' => $user['role'],
        ]);

        if ($user['role'] === 'admin') {
            session()->set([
                'admin_user_id'   => $user['id'],
                'admin_user_name' => $user['name'],
                'admin_role'      => $user['role'],
            ]);
            $redirect = $this->request->getPost('redirect_after_login') ?: session()->getFlashdata('redirect_after_login');
            $target   = ($redirect && strpos($redirect, '//') === false && strpos($redirect, 'admin') === 0) ? '/' . ltrim($redirect, '/') : '/admin/dashboard';
            return redirect()->to($target)->with('status', 'success')->with('message', 'Welcome back, ' . esc($user['name']) . '!');
        }

        $redirect = $this->request->getPost('redirect_after_login') ?: session()->getFlashdata('redirect_after_login');
        $target   = $redirect && strpos($redirect, '//') === false ? '/' . ltrim($redirect, '/') : '/';
        return redirect()->to($target)->with('status', 'success')->with('message', 'Welcome back, ' . esc($user['name']) . '!');
    }

    public function signup()
    {
        if (session()->get('user_id')) {
            return redirect()->to('/');
        }

        return view('auth/signup', ['title' => 'Create account']);
    }

    public function register()
    {
        $rules = [
            'name'             => 'required|min_length[2]|max_length[100]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'address'          => 'required|min_length[5]',
            'mobile_number'    => 'required|numeric|min_length[10]|max_length[15]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return view('auth/signup', [
                'title'      => 'Create account',
                'validation' => $this->validator,
            ]);
        }

        $data = [
            'name'          => $this->request->getPost('name'),
            'email'         => $this->request->getPost('email'),
            'address'       => $this->request->getPost('address'),
            'mobile_number' => $this->request->getPost('mobile_number'),
            'password'      => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => 'user',
            'is_active'     => 1,
        ];

        $this->userModel->insert($data);

        $user = $this->userModel->getByEmail($data['email']);
        session()->set([
            'user_id'   => $user['id'],
            'user_name' => $user['name'],
            'user_role' => $user['role'],
        ]);

        return redirect()->to('/')->with('status', 'success')->with('message', 'Account created. Welcome, ' . esc($user['name']) . '!');
    }

    public function logout()
    {
        session()->remove(['user_id', 'user_name', 'user_role', 'admin_user_id', 'admin_user_name', 'admin_role']);
        return redirect()->to('/')->with('status', 'success')->with('message', 'You have been logged out.');
    }

    public function forgotPassword()
    {
        return view('auth/forgot_password', ['title' => 'Forgot Password']);
    }

    public function sendResetLink()
    {
        $email = $this->request->getPost('email');
        $user = $this->userModel->where('email', $email)->first();

        if ($user) {
            $token = bin2hex(random_bytes(16));
            $this->userModel->update($user['id'], [
                'reset_token' => $token,
                'reset_expires' => date('Y-m-d H:i:s', strtotime('+1 hour'))
            ]);

            // In a real app, you would send an email here.
            // For this project, we'll simulate it by putting the link in a flash message.
            $resetLink = base_url("/reset-password/$token");
            return redirect()->back()->with('status', 'success')->with('message', "Password reset link has been generated (Demo Mode). <a href='$resetLink' class='alert-link'>Click here to reset your password</a>");
        }

        return redirect()->back()->with('status', 'danger')->with('message', 'Email address not found.');
    }

    public function resetPassword($token = null)
    {
        if (!$token) return redirect()->to('/login');

        $user = $this->userModel->where('reset_token', $token)
                               ->where('reset_expires >=', date('Y-m-d H:i:s'))
                               ->first();

        if (!$user) {
            return redirect()->to('/forgot-password')->with('status', 'danger')->with('message', 'Invalid or expired reset link.');
        }

        return view('auth/reset_password', [
            'title' => 'Reset Password',
            'token' => $token
        ]);
    }

    public function updatePassword()
    {
        $token = $this->request->getPost('token');
        $rules = [
            'password' => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]'
        ];

        if (!$this->validate($rules)) {
            return view('auth/reset_password', [
                'title' => 'Reset Password',
                'token' => $token,
                'validation' => $this->validator
            ]);
        }

        $user = $this->userModel->where('reset_token', $token)
                               ->where('reset_expires >=', date('Y-m-d H:i:s'))
                               ->first();

        if (!$user) {
            return redirect()->to('/forgot-password')->with('status', 'danger')->with('message', 'Session expired. Please try again.');
        }

        $this->userModel->update($user['id'], [
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'reset_token' => null,
            'reset_expires' => null
        ]);

        return redirect()->to('/login')->with('status', 'success')->with('message', 'Password updated successfully. You can now login.');
    }
}
