<?php

namespace App\Controllers;

use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\TahunAkademikModel;

class Nilai extends BaseController
{
    public function index(): string
    {
        $thnList     = (new TahunAkademikModel())->orderBy('id_thn_akad', 'DESC')->findAll();
        $mhsList     = (new MahasiswaModel())->getWithProdi();
        $selectedNim = (string) ($this->request->getGet('nim') ?? ($mhsList[0]['nim'] ?? ''));
        $selectedThn = (int) ($this->request->getGet('id_thn_akad') ?? ($thnList[0]['id_thn_akad'] ?? 0));

        $krsItems = ($selectedNim && $selectedThn) ? (new KrsModel())->getKrsByNimAndThn($selectedNim, $selectedThn) : [];

        return view('nilai/index', [
            'title'       => 'Input Nilai — SIAKAD',
            'thnList'     => $thnList,
            'mhsList'     => $mhsList,
            'selectedNim' => $selectedNim,
            'selectedThn' => $selectedThn,
            'krsItems'    => $krsItems,
            'grades'      => array_keys(KrsModel::GRADE_WEIGHT),
        ]);
    }

    public function update()
    {
        $nilaiMap    = (array) $this->request->getPost('nilai');
        $selectedNim = (string) $this->request->getPost('nim');
        $selectedThn = (int) $this->request->getPost('id_thn_akad');

        $krsModel = new KrsModel();
        foreach ($nilaiMap as $idKrs => $huruf) {
            $huruf = strtoupper(trim((string) $huruf));
            $krsModel->update((int) $idKrs, ['nilai' => $huruf !== '' ? $huruf : null]);
        }

        return redirect()->to("/nilai?nim={$selectedNim}&id_thn_akad={$selectedThn}")->with('success', 'Nilai mahasiswa berhasil disimpan.');
    }
}
