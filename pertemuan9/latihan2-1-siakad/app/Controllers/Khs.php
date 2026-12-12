<?php

namespace App\Controllers;

use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\TahunAkademikModel;

class Khs extends BaseController
{
    public function index(): string
    {
        $thnList     = (new TahunAkademikModel())->orderBy('id_thn_akad', 'DESC')->findAll();
        $mhsList     = (new MahasiswaModel())->getWithProdi();
        $selectedNim = (string) ($this->request->getGet('nim') ?? ($mhsList[0]['nim'] ?? ''));
        $selectedThn = (int) ($this->request->getGet('id_thn_akad') ?? ($thnList[0]['id_thn_akad'] ?? 0));

        $mahasiswa = $selectedNim ? (new MahasiswaModel())->findByNim($selectedNim) : null;
        $krsItems  = ($selectedNim && $selectedThn) ? (new KrsModel())->getKrsByNimAndThn($selectedNim, $selectedThn) : [];

        $totalSks   = 0;
        $totalBobot = 0.0;
        foreach ($krsItems as &$item) {
            $bobot               = KrsModel::gradePoint($item['nilai']);
            $item['bobot']       = $bobot;
            $item['mutu']        = $bobot * (int) $item['sks'];
            if (! empty($item['nilai'])) {
                $totalSks   += (int) $item['sks'];
                $totalBobot += $item['mutu'];
            }
        }
        unset($item);

        $ips = $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0.00;

        return view('khs/index', [
            'title'       => 'Kartu Hasil Studi (KHS) — SIAKAD',
            'thnList'     => $thnList,
            'mhsList'     => $mhsList,
            'selectedNim' => $selectedNim,
            'selectedThn' => $selectedThn,
            'mahasiswa'   => $mahasiswa,
            'krsItems'    => $krsItems,
            'totalSks'    => $totalSks,
            'totalBobot'  => $totalBobot,
            'ips'         => $ips,
        ]);
    }

    public function transkrip(): string
    {
        $mhsList     = (new MahasiswaModel())->getWithProdi();
        $selectedNim = (string) ($this->request->getGet('nim') ?? ($mhsList[0]['nim'] ?? ''));
        $mahasiswa   = $selectedNim ? (new MahasiswaModel())->findByNim($selectedNim) : null;
        $items       = $selectedNim ? (new KrsModel())->getTranskripByNim($selectedNim) : [];

        $totalSks   = 0;
        $totalBobot = 0.0;
        foreach ($items as &$item) {
            $bobot         = KrsModel::gradePoint($item['nilai']);
            $item['bobot'] = $bobot;
            $item['mutu']  = $bobot * (int) $item['sks'];
            if (! empty($item['nilai'])) {
                $totalSks   += (int) $item['sks'];
                $totalBobot += $item['mutu'];
            }
        }
        unset($item);

        $ipk = $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0.00;

        return view('khs/transkrip', [
            'title'       => 'Transkrip Nilai — SIAKAD',
            'mhsList'     => $mhsList,
            'selectedNim' => $selectedNim,
            'mahasiswa'   => $mahasiswa,
            'items'       => $items,
            'totalSks'    => $totalSks,
            'totalBobot'  => $totalBobot,
            'ipk'         => $ipk,
        ]);
    }
}
