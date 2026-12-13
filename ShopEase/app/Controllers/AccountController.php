<?php

namespace App\Controllers;

use App\Models\AddressModel;
use App\Models\OrderModel;
use App\Models\UserModel;

class AccountController extends BaseController
{
    public function index()
    {
        $userId = (int) session()->get('user_id');

        $userModel    = new UserModel();
        $addressModel = new AddressModel();
        $orderModel   = new OrderModel();

        $user = $userModel->find($userId);
        $addresses = $addressModel
            ->where('id_user', $userId)
            ->orderBy('is_default', 'DESC')
            ->orderBy('id_address', 'DESC')
            ->findAll();

        $recentOrders = $orderModel
            ->where('id_user', $userId)
            ->orderBy('id_order', 'DESC')
            ->findAll(5);

        $totalOrders = $orderModel->where('id_user', $userId)->countAllResults();

        return view('frontend/account', [
            'title'        => 'Profil & Alamat Saya - ShopEase',
            'user'         => $user,
            'addresses'    => $addresses,
            'recentOrders' => $recentOrders,
            'totalOrders'  => $totalOrders,
        ]);
    }

    public function updateProfile()
    {
        $userId = (int) session()->get('user_id');

        $rules = [
            'name'  => 'required|min_length[3]|max_length[100]',
            'phone' => 'permit_empty|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $name = trim((string) $this->request->getPost('name'));
        $userModel->update($userId, [
            'name'    => $name,
            'phone'   => trim((string) $this->request->getPost('phone')) ?: null,
            'address' => trim((string) $this->request->getPost('address')) ?: null,
        ]);

        session()->set('name', $name);

        return redirect()->to('/account')->with('success', 'Profil berhasil diperbarui.');
    }

    public function storeAddress()
    {
        $userId = (int) session()->get('user_id');

        $rules = [
            'recipient_name' => 'required|min_length[3]|max_length[100]',
            'phone'          => 'required|min_length[8]|max_length[20]',
            'address'        => 'required|min_length[8]',
            'city'           => 'required|max_length[100]',
            'province'       => 'required|max_length[100]',
            'postal_code'    => 'required|max_length[15]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $addressModel = new AddressModel();
        $isDefault = $this->request->getPost('is_default') ? 1 : 0;

        if ($isDefault === 1) {
            $addressModel->where('id_user', $userId)->set(['is_default' => 0])->update();
        }

        $addressModel->insert([
            'id_user'        => $userId,
            'recipient_name' => trim((string) $this->request->getPost('recipient_name')),
            'phone'          => trim((string) $this->request->getPost('phone')),
            'address'        => trim((string) $this->request->getPost('address')),
            'city'           => trim((string) $this->request->getPost('city')),
            'province'       => trim((string) $this->request->getPost('province')),
            'postal_code'    => trim((string) $this->request->getPost('postal_code')),
            'is_default'     => $isDefault,
        ]);

        return redirect()->back()->with('success', 'Alamat pengiriman baru berhasil disimpan.');
    }

    public function deleteAddress(int $id)
    {
        $userId = (int) session()->get('user_id');
        $addressModel = new AddressModel();

        $addr = $addressModel->where('id_address', $id)->where('id_user', $userId)->first();
        if (! $addr) {
            return redirect()->back()->with('error', 'Alamat tidak ditemukan.');
        }

        $addressModel->delete($id);

        return redirect()->back()->with('success', 'Alamat berhasil dihapus.');
    }
}
