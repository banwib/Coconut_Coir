<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        $userId  = $session->get('admin_user_id');
        $role    = $session->get('admin_role');

        if (! $userId || $role !== 'admin') {
            return redirect()->to('/login')->with('redirect_after_login', 'admin/dashboard')->with('error', 'Please log in admin account toaccess the admin area.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}
