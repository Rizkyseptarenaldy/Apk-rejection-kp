<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        log_message('debug', '=== AUTH LOGIN START ===');
        log_message('debug', 'Method: ' . $this->request->getMethod());
        log_message('debug', 'URL: ' . current_url());

        // Jika sudah login, redirect ke dashboard
        if (session()->get('logged_in')) {
            log_message('debug', 'Already logged in, redirecting to dashboard');
            return redirect()->to('/dashboard');
        }

        // Handle POST request (case-insensitive check)
        if (strtolower($this->request->getMethod()) === 'post') {
            log_message('debug', 'POST request detected');
            
            // Log semua data POST
            $postData = $this->request->getPost();
            log_message('debug', 'POST data: ' . print_r($postData, true));
            
            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            log_message('debug', "Login attempt - Username: '{$username}', Password: '{$password}'");

            if (empty($username) || empty($password)) {
                log_message('debug', 'Empty username or password');
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON(['status' => 'error', 'message' => 'Username dan password harus diisi']);
                }
                return redirect()->back()->with('error', 'Username dan password harus diisi');
            }

            try {
                $userModel = new UserModel();
                
                // Debug: cek semua users dulu
                $allUsers = $userModel->findAll();
                log_message('debug', 'All users in DB: ' . count($allUsers));
                foreach ($allUsers as $u) {
                    log_message('debug', "User: {$u['username']} (active: {$u['is_active']})");
                }
                
                $user = $userModel->where('username', $username)
                                ->where('is_active', 1)
                                ->first();

                if ($user) {
                    log_message('debug', "User found: {$user['username']}");
                    log_message('debug', "Password hash in DB: {$user['password']}");
                    
                    $passwordValid = password_verify($password, $user['password']);
                    log_message('debug', "Password verification: " . ($passwordValid ? 'SUCCESS' : 'FAILED'));

                    if ($passwordValid) {
                        $sessionData = [
                            'user_id' => $user['id'],
                            'username' => $user['username'],
                            'role' => $user['role'],
                            'nama_lengkap' => $user['nama_lengkap'],
                            'logged_in' => true
                        ];
                        
                        session()->set($sessionData);
                        log_message('debug', 'Session set successfully: ' . print_r($sessionData, true));
                        if ($this->request->isAJAX()) {
                            return $this->response->setJSON(['status' => 'success', 'message' => 'Login berhasil!']);
                        }
                        return redirect()->to('/dashboard')->with('success', 'Login berhasil!');
                    } else {
                        log_message('debug', 'Password verification failed');
                        if ($this->request->isAJAX()) {
                            return $this->response->setJSON(['status' => 'error', 'message' => 'Username atau password salah']);
                        }
                        return redirect()->back()->with('error', 'Username atau password salah');
                    }
                } else {
                    log_message('debug', "User not found or inactive: {$username}");
                    if ($this->request->isAJAX()) {
                        return $this->response->setJSON(['status' => 'error', 'message' => 'Username atau password salah']);
                    }
                    return redirect()->back()->with('error', 'Username atau password salah');
                }

            } catch (\Exception $e) {
                log_message('error', 'Login error: ' . $e->getMessage());
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON(['status' => 'error', 'message' => 'Terjadi kesalahan sistem']);
                }
                return redirect()->back()->with('error', 'Terjadi kesalahan sistem');
            }
        }

        log_message('debug', 'Displaying login form');
        log_message('debug', '=== AUTH LOGIN END ===');
        return view('auth/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logout berhasil!');
    }

    // Method untuk test langsung
    public function testDirectLogin()
    {
        echo "<h1>Direct Login Test</h1>";
        
        // Test langsung tanpa form
        $username = 'admin';
        $password = 'password';
        
        echo "Testing: {$username} / {$password}<br>";
        
        $userModel = new UserModel();
        $user = $userModel->where('username', $username)
                        ->where('is_active', 1)
                        ->first();
        
        if ($user) {
            echo "User found!<br>";
            $valid = password_verify($password, $user['password']);
            echo "Password valid: " . ($valid ? 'YES' : 'NO') . "<br>";
            
            if ($valid) {
                session()->set([
                    'user_id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'nama_lengkap' => $user['nama_lengkap'],
                    'logged_in' => true
                ]);
                echo "Session set! Check <a href='/debug-session'>session debug</a><br>";
                echo "<a href='/dashboard'>Go to Dashboard</a><br>";
            }
        } else {
            echo "User not found!<br>";
        }
    }
}