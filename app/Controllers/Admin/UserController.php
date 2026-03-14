<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;
    protected $helpers = ['form'];

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $perPage = (int) ($this->request->getGet('per_page') ?: 10);
        $search  = $this->request->getGet('search');
        $role    = $this->request->getGet('role');
        $status  = $this->request->getGet('status');
        $orderBy = $this->request->getGet('order_by') ?: 'id';
        $orderDir = $this->request->getGet('order_dir') === 'desc' ? 'desc' : 'asc';

        $users = $this->userModel->getPaginated($perPage, $search, $role, $status, $orderBy, $orderDir);

        return view('admin/users/index', [
            'title'    => 'Users',
            'users'    => $users,
            'pager'    => $this->userModel->pager,
            'search'   => $search,
            'role'     => $role,
            'status'   => $status,
            'orderBy'  => $orderBy,
            'orderDir' => $orderDir,
        ]);
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('status', 'danger')->with('message', 'User not found.');
        }

        return view('admin/users/edit', [
            'title' => 'Edit User',
            'user'  => $user,
        ]);
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('status', 'danger')->with('message', 'User not found.');
        }

        $rules = [
            'name'     => 'required|min_length[2]|max_length[100]',
            'email'    => 'required|valid_email',
            'role'     => 'required|in_list[admin,user]',
            'is_active'=> 'permit_empty|in_list[0,1]',
        ];

        $emailRule = 'required|valid_email';
        if ($this->request->getPost('email') !== $user['email']) {
            $emailRule .= '|is_unique[users.email]';
        }
        $rules['email'] = $emailRule;

        $password = $this->request->getPost('password');
        if ($password !== '') {
            $rules['password'] = 'min_length[6]';
        }

        if (! $this->validate($rules)) {
            return view('admin/users/edit', [
                'title'     => 'Edit User',
                'user'      => array_merge($user, [
                    'name'     => $this->request->getPost('name'),
                    'email'    => $this->request->getPost('email'),
                    'role'     => $this->request->getPost('role'),
                    'is_active'=> $this->request->getPost('is_active'),
                ]),
                'validation' => $this->validator,
            ]);
        }

        $data = [
            'name'      => $this->request->getPost('name'),
            'email'     => $this->request->getPost('email'),
            'role'      => $this->request->getPost('role'),
            'is_active' => (int) $this->request->getPost('is_active') ? 1 : 0,
        ];
        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/admin/users')->with('status', 'success')->with('message', 'User updated successfully.');
    }

    public function toggle($id)
    {
        $currentUserId = session()->get('admin_user_id');
        if ((int) $id === (int) $currentUserId) {
            return redirect()->back()->with('status', 'danger')->with('message', 'You cannot disable your own account.');
        }

        if (! $this->userModel->toggleStatus($id)) {
            return redirect()->back()->with('status', 'danger')->with('message', 'User not found.');
        }
        return redirect()->back()->with('status', 'success')->with('message', 'User status updated.');
    }
}
