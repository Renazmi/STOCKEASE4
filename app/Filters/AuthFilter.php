<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = \Config\Services::session();
        
        if (!$session->get('logged_in')) {
            if ($request->isAJAX()) {
                return service('response')->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(401);
            }
            return redirect()->to(base_url('auth'));
        }

        // Check role if specified (for admin routes)
        if ($arguments) {
            $role = $session->get('role');
            if (!in_array($role, $arguments)) {
                if ($request->isAJAX()) {
                    return service('response')->setJSON(['success' => false, 'message' => 'Unauthorized'])->setStatusCode(403);
                }
                return redirect()->to(base_url('auth'))->with('error', 'Unauthorized access');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}

