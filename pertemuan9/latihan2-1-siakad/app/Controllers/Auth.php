<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('siakad_logged_in')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->where('is_active', 1)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        session()->set([
            'siakad_logged_in' => true,
            'siakad_user_id'   => $user['id'],
            'siakad_username'  => $user['username'],
            'siakad_full_name' => $user['full_name'],
            'siakad_level'     => $user['level'],
        ]);

        return redirect()->to('/dashboard')->with('success', 'Selamat datang di SIAKAD, ' . $user['full_name'] . '!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Berhasil logout dari SIAKAD.');
    }
}
