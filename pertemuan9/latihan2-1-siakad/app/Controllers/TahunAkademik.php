<?php

namespace App\Controllers;

use App\Models\TahunAkademikModel;

class TahunAkademik extends BaseController
{
    public function index(): string
    {
        return view('tahun_akademik/index', [
            'title' => 'Tahun Akademik — SIAKAD',
            'tahun' => (new TahunAkademikModel())->orderBy('id_thn_akad', 'DESC')->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate(['tahun_akademik' => 'required', 'semester' => 'required'])) {
            return redirect()->back()->with('error', 'Tahun Akademik dan Semester wajib diisi.');
        }

        (new TahunAkademikModel())->insert([
            'tahun_akademik' => trim((string) $this->request->getPost('tahun_akademik')),
            'semester'       => $this->request->getPost('semester'),
            'status'         => 'Tidak Aktif',
        ]);
        return redirect()->to('/tahun-akademik')->with('success', 'Tahun akademik berhasil ditambahkan.');
    }

    public function activate(int $id)
    {
        $model = new TahunAkademikModel();
        $model->where('status', 'Aktif')->set(['status' => 'Tidak Aktif'])->update();
        $model->update($id, ['status' => 'Aktif']);
        return redirect()->to('/tahun-akademik')->with('success', 'Tahun akademik aktif berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        (new TahunAkademikModel())->delete($id);
        return redirect()->to('/tahun-akademik')->with('success', 'Tahun akademik berhasil dihapus.');
    }
}
