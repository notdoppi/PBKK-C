<?php

namespace App\Controllers;

use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MatakuliahModel;
use App\Models\TahunAkademikModel;

class Krs extends BaseController
{
    public function index(): string
    {
        $thnList   = (new TahunAkademikModel())->orderBy('id_thn_akad', 'DESC')->findAll();
        $mhsList   = (new MahasiswaModel())->getWithProdi();
        $matkulAll = (new MatakuliahModel())->getWithProdi();

        $selectedNim = (string) ($this->request->getGet('nim') ?? ($mhsList[0]['nim'] ?? ''));
        $selectedThn = (int) ($this->request->getGet('id_thn_akad') ?? ($thnList[0]['id_thn_akad'] ?? 0));

        $mahasiswa = $selectedNim ? (new MahasiswaModel())->findByNim($selectedNim) : null;
        $krsItems  = ($selectedNim && $selectedThn) ? (new KrsModel())->getKrsByNimAndThn($selectedNim, $selectedThn) : [];

        return view('krs/index', [
            'title'       => 'Kartu Rencana Studi (KRS) — SIAKAD',
            'thnList'     => $thnList,
            'mhsList'     => $mhsList,
            'matkulAll'   => $matkulAll,
            'selectedNim' => $selectedNim,
            'selectedThn' => $selectedThn,
            'mahasiswa'   => $mahasiswa,
            'krsItems'    => $krsItems,
        ]);
    }

    public function store()
    {
        $nim         = trim((string) $this->request->getPost('nim'));
        $idThnAkad   = (int) $this->request->getPost('id_thn_akad');
        $idMatkul    = (int) $this->request->getPost('id_matakuliah');

        $krsModel = new KrsModel();
        $exists   = $krsModel->where([
            'nim'           => $nim,
            'id_thn_akad'   => $idThnAkad,
            'id_matakuliah' => $idMatkul,
        ])->countAllResults();

        if ($exists > 0) {
            return redirect()->to("/krs?nim={$nim}&id_thn_akad={$idThnAkad}")->with('error', 'Mata kuliah tersebut sudah diambil pada KRS ini.');
        }

        $krsModel->insert([
            'nim'           => $nim,
            'id_thn_akad'   => $idThnAkad,
            'id_matakuliah' => $idMatkul,
            'nilai'         => null,
        ]);

        return redirect()->to("/krs?nim={$nim}&id_thn_akad={$idThnAkad}")->with('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }

    public function delete(int $id)
    {
        $krsModel = new KrsModel();
        $item     = $krsModel->find($id);
        if ($item) {
            $krsModel->delete($id);
            return redirect()->to("/krs?nim={$item['nim']}&id_thn_akad={$item['id_thn_akad']}")->with('success', 'Mata kuliah dihapus dari KRS.');
        }
        return redirect()->to('/krs');
    }
}
