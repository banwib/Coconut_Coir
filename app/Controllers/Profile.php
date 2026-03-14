<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController
{
    protected $helpers = ['form'];
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }

        $user = $this->userModel->find(session()->get('user_id'));
        
        return view('pages/profile', [
            'title' => 'My Profile',
            'user'  => $user
        ]);
    }

    public function update()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }

        $id = session()->get('user_id');
        $rules = [
            'name'          => 'required|min_length[2]|max_length[100]',
            'address'       => 'required|min_length[5]',
            'mobile_number' => 'required|numeric|min_length[10]|max_length[15]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }

        $data = [
            'name'          => $this->request->getPost('name'),
            'address'       => $this->request->getPost('address'),
            'mobile_number' => $this->request->getPost('mobile_number'),
        ];

        // Only update password if provided
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            if (strlen($password) < 6) {
                return redirect()->back()->with('error', 'Password must be at least 6 characters.');
            }
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);
        session()->set('user_name', $data['name']);

        return redirect()->to('/profile')->with('status', 'success')->with('message', 'Profile updated successfully.');
    }
}
