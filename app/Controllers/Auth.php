<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseController
{
    public function index()
    {
        //jika sudah login, redirect ke dashboard, jangan tampilkan laman login
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/inbound');
        }

        return view('auth/login');  
    }
    public function login()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', 'username and password are required.');
        }   

        $username = trim((string)$this->request->getPost('username'));
        $password = trim((string)$this->request->getPost('password'));

        $userModel = new \App\Models\UserModel();

        $user = $userModel
        ->where('username', $username)
        ->first();

        //periksa apakah user ditemukan dan password cocok

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            // Set session data

            return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Invalid username or password.');
        }
        //periksa apakah user aktif
        if ((int)$user['is_active'] !== 1) {
            return redirect()
            ->back()
            ->withInput()
            ->with('error', 'User is not active.');
        }
        //role user valid
        $allowedRoles = ['checker', 'spv', 'super_admin'];
        if (!in_array($user['role'], $allowedRoles, true)) {
            return redirect()
            ->back()
            ->withInput()
            ->with('error', 'User role is not valid.');
        }
        //regenerate session id untuk mencegah session fixation
        session()->regenerate(true);

        //simpan seesion user 
            session()->set([
                'user_id' => $user['id'],
                'isLoggedIn' => true,
                'username' => $user['username'],
                'role' => $user['role'],
            ]);
//pengalihan halaman dashboard yg masih dibuat
            return redirect()->to('/inbound');
            with('success', 'Login successful. Welcome, ' . $user['username'] . '!');

        } 
        public function logout()
        {
            session()->destroy();
            return redirect()->to('/login')->with('success', 'You have been logged out successfully.');
        }
    }

