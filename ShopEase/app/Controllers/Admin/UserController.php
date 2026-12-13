<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $users     = $userModel->orderBy('id_user', 'DESC')->findAll();

        return view('admin/users/index', [
            'title' => 'Manajemen Pengguna - ShopEase',
            'users' => $users,
        ]);
    }

    public function updateRole(int $userId)
    {
        $currentAdminId = (int) session()->get('user_id');
        if ($userId === $currentAdminId) {
            return redirect()->back()->with('error', 'Anda tidak dapat mengubah role atau status akun Anda sendiri.');
        }

        $rules = [
            'role'      => 'required|in_list[customer,operator,admin]',
            'is_active' => 'required|in_list[0,1]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', 'Input role atau status tidak valid.');
        }

        $userModel = new UserModel();
        $user      = $userModel->find($userId);
        if (! $user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $userModel->update($userId, [
            'role'      => (string) $this->request->getPost('role'),
            'is_active' => (int) $this->request->getPost('is_active'),
        ]);

        return redirect()->to('/admin/users')
            ->with('success', 'Role & status pengguna "' . $user['name'] . '" berhasil diperbarui.');
    }
}
