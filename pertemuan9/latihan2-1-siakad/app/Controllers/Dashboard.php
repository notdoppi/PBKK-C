<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Models\JurusanModel;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MatakuliahModel;
use App\Models\ProdiModel;
use App\Models\TahunAkademikModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $thnAktif = (new TahunAkademikModel())->where('status', 'Aktif')->first();

        return view('dashboard/index', [
            'title'          => 'Dashboard — SIAKAD',
            'totalMahasiswa' => (new MahasiswaModel())->countAllResults(),
            'totalDosen'     => (new DosenModel())->countAllResults(),
            'totalMatkul'    => (new MatakuliahModel())->countAllResults(),
            'totalProdi'     => (new ProdiModel())->countAllResults(),
            'totalJurusan'   => (new JurusanModel())->countAllResults(),
            'totalKrs'       => (new KrsModel())->countAllResults(),
            'thnAktif'       => $thnAktif,
            'mahasiswaList'  => (new MahasiswaModel())->getWithProdi(),
        ]);
    }
}
