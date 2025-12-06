<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $request;
    protected $helpers = ['form', 'url', 'session'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        
        // Cek session untuk setiap controller yang extend BaseController
        $this->checkLogin();
    }

    protected function checkLogin()
    {
        $currentURL = current_url();
        $loginURL = site_url('login');
        
        // Jika belum login dan bukan di halaman login
        if (!session()->get('logged_in') && !strpos($currentURL, $loginURL)) {
            return redirect()->to('/login');
        }
        
        // Jika sudah login dan mencoba akses halaman login
        if (session()->get('logged_in') && strpos($currentURL, $loginURL)) {
            return redirect()->to('/dashboard');
        }
    }

    protected function checkRole($allowedRoles = [])
    {
        $userRole = session()->get('role');
        
        if (!in_array($userRole, $allowedRoles)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }
}