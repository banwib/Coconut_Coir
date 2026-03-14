<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Auth extends BaseController
{
    public function logout()
    {
        session()->remove(['admin_user_id', 'admin_user_name', 'admin_role', 'user_id', 'user_name', 'user_role']);
        return redirect()->to('/login')->with('status', 'success')->with('message', 'You have been logged out.');
    }
}
