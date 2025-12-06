<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $currentPath = $request->getUri()->getPath();
        
        // Jika user belum login dan mencoba akses halaman selain login
        if (!session()->get('logged_in') && !in_array($currentPath, ['login', 'auth/login'])) {
            return redirect()->to('/login');
        }

        // Jika user sudah login dan mencoba akses halaman login
        if (session()->get('logged_in') && in_array($currentPath, ['login', 'auth/login'])) {
            return redirect()->to('/dashboard');
        }

        // Role-based access control
        if (session()->get('logged_in') && !empty($arguments)) {
            $userRole = session()->get('role');
            
            if (!in_array($userRole, $arguments)) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}