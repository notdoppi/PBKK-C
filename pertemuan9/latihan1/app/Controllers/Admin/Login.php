<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/admin');
        }

        return view('admin/login_page', [
            'title' => 'Login Admin — Tokobuah',
        ]);
    }

    public function authenticate()
    {
        $identifier = trim((string) $this->request->getPost('username'));
        $password   = (string) $this->request->getPost('password');

        if ($identifier === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Username/Email dan Password wajib diisi.');
        }

        $userModel = new UserModel();
        $user      = $userModel->findByUsernameOrEmail($identifier);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username/Email atau Password salah.');
        }

        $userModel->updateLastLogin((int) $user['user_id']);

        session()->set([
            'user_id'    => $user['user_id'],
            'username'   => $user['username'],
            'full_name'  => $user['full_name'],
            'email'      => $user['email'],
            'role'       => $user['role'],
            'isLoggedIn' => true,
        ]);

        return redirect()->to('/admin')->with('success', 'Selamat datang, ' . $user['full_name'] . '!');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login')->with('success', 'Anda telah berhasil logout.');
    }
}
