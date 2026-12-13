<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole((string) session()->get('role'));
        }

        return view('auth/register', [
            'title' => 'Registrasi - ShopEase',
        ]);
    }

    public function store()
    {
        $rules = [
            'name' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama wajib diisi.',
                    'min_length' => 'Nama minimal 3 karakter.',
                    'max_length' => 'Nama maksimal 100 karakter.',
                ],
            ],
            'email' => [
                'rules'  => 'required|valid_email|max_length[100]|is_unique[users.email]',
                'errors' => [
                    'required'    => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique'   => 'Email sudah terdaftar.',
                ],
            ],
            'phone' => [
                'rules'  => 'permit_empty|max_length[20]',
                'errors' => [
                    'max_length' => 'Nomor telepon maksimal 20 karakter.',
                ],
            ],
            'password' => [
                'rules'  => 'required|min_length[8]',
                'errors' => [
                    'required'   => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 8 karakter.',
                ],
            ],
            'password_confirm' => [
                'rules'  => 'required|matches[password]',
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi.',
                    'matches'  => 'Konfirmasi password tidak sama.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return view('auth/register', [
                'title'      => 'Registrasi - ShopEase',
                'validation' => $this->validator,
            ]);
        }

        // Role selalu ditetapkan 'customer' pada registrasi publik (keamanan RBAC)
        $this->userModel->insert([
            'name'      => trim((string) $this->request->getPost('name')),
            'email'     => strtolower(trim((string) $this->request->getPost('email'))),
            'password'  => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'      => 'customer',
            'phone'     => trim((string) $this->request->getPost('phone')) ?: null,
            'address'   => trim((string) $this->request->getPost('address')) ?: null,
            'is_active' => 1,
        ]);

        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole((string) session()->get('role'));
        }

        return view('auth/login', [
            'title' => 'Login - ShopEase',
        ]);
    }

    public function authenticate()
    {
        // Rate limiting percobaan login (maks 10 percobaan per menit per IP)
        $throttler = service('throttler');
        if ($throttler->check(md5($this->request->getIPAddress() . '_login'), 10, MINUTE) === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terlalu banyak percobaan login. Silakan tunggu 1 menit.');
        }

        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return view('auth/login', [
                'title'      => 'Login - ShopEase',
                'validation' => $this->validator,
            ]);
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $user = $this->userModel->where('email', $email)->first();

        // Pesan kesalahan generik agar tidak membocorkan apakah email terdaftar (PRD Sec. 13)
        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email atau password salah.');
        }

        if ((int) ($user['is_active'] ?? 1) !== 1) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Akun Anda sedang dinonaktifkan. Hubungi administrator.');
        }

        // Regenerasi session ID untuk mencegah session fixation
        session()->regenerate(true);

        session()->set([
            'isLoggedIn' => true,
            'logged_in'  => true,
            'user_id'    => (int) $user['id_user'],
            'name'       => $user['name'],
            'email'      => $user['email'],
            'role'       => $user['role'],
        ]);

        return $this->redirectByRole($user['role']);
    }

    public function logout()
    {
        session()->remove(['isLoggedIn', 'logged_in', 'user_id', 'name', 'email', 'role']);
        session()->destroy();

        return redirect()->to('/login')
            ->with('success', 'Anda berhasil logout.');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin'    => redirect()->to('/admin'),
            'operator' => redirect()->to('/operator'),
            default    => redirect()->to('/'),
        };
    }
}
