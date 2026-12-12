<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login', ['title' => 'Login — Toko Online CI4']);
    }

    public function attemptLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())->where('username', $username)->first();
        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        session()->set([
            'shop_logged_in' => true,
            'shop_user_id'   => $user['id'],
            'shop_nama'      => $user['nama'],
            'shop_username'  => $user['username'],
            'shop_role_id'   => (int) $user['role_id'],
        ]);

        if ((int) $user['role_id'] === 1) {
            return redirect()->to('/admin')->with('success', 'Selamat datang, Admin!');
        }
        return redirect()->to('/')->with('success', 'Selamat berbelanja, ' . $user['nama'] . '!');
    }

    public function register()
    {
        return view('auth/register', ['title' => 'Registrasi — Toko Online CI4']);
    }

    public function storeRegister()
    {
        if (! $this->validate([
            'nama'     => 'required|min_length[2]',
            'username' => 'required|min_length[3]|is_unique[users.username]',
            'password' => 'required|min_length[5]',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new UserModel())->insert([
            'nama'       => trim((string) $this->request->getPost('nama')),
            'username'   => trim((string) $this->request->getPost('username')),
            'password'   => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role_id'    => 2,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout()
    {
        session()->remove(['shop_logged_in', 'shop_user_id', 'shop_nama', 'shop_username', 'shop_role_id']);
        return redirect()->to('/')->with('success', 'Anda telah logout.');
    }
}
