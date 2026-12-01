<?php

namespace App\Services;

use DateTime;

class KamusService
{
    public function jenisKelamin($jenisKelamin)
    {
        if ($jenisKelamin === 'L') {
            return 'Laki-laki';
        } else if ($jenisKelamin === 'P') {
            return 'Perempuan';
        }
        return null;
    }

    protected function umurArray($tanggalLahir, $tanggal)
    {
        $tanggalLahir = new DateTime($tanggalLahir);
        $tanggal      = new DateTime($tanggal);
        $diff         = $tanggalLahir->diff($tanggal);
        return [
            'tahun' => $diff->y,
            'bulan' => $diff->m,
            'hari'  => $diff->d,
        ];
    }

    public function umur($tanggalLahir, $tanggal)
    {
        $umurArray = $this->umurArray($tanggalLahir, $tanggal);
        return $umurArray['tahun'] . ' tahun ' . $umurArray['bulan'] . ' bulan ' . $umurArray['hari'] . ' hari';
    }

    public function golonganUmur($tanggalLahir, $tanggal)
    {
        $umurArray = $this->umurArray($tanggalLahir, $tanggal);
        $tahun      = $umurArray['tahun'];
        $bulan      = $umurArray['bulan'];
        $hari       = $umurArray['hari'];
        $totalBulan = ($tahun * 12) + $bulan;

        if ($tahun == 0 && $bulan == 0 && $hari < 1) {
            return '1-23 jam';
        }
        if ($tahun == 0 && $bulan == 0 && $hari >= 1 && $hari <= 7) {
            return '1-7 hari';
        }
        if ($tahun == 0 && $bulan == 0 && $hari >= 8 && $hari <= 28) {
            return '8-28 hari';
        }
        if ($totalBulan < 3) {
            return '29 hari - <3 bulan';
        }
        if ($totalBulan >= 3 && $totalBulan < 6) {
            return '3 - <6 bulan';
        }
        if ($totalBulan >= 6 && $totalBulan <= 11) {
            return '6-11 bulan';
        }
        if ($tahun >= 1 && $tahun <= 4) {
            return '1-4 tahun';
        }
        if ($tahun >= 5 && $tahun <= 9) {
            return '5-9 tahun';
        }
        if ($tahun >= 10 && $tahun <= 14) {
            return '10-14 tahun';
        }
        if ($tahun >= 15 && $tahun <= 19) {
            return '15-19 tahun';
        }
        if ($tahun >= 20 && $tahun <= 24) {
            return '20-24 tahun';
        }
        if ($tahun >= 25 && $tahun <= 29) {
            return '25-29 tahun';
        }
        if ($tahun >= 30 && $tahun <= 34) {
            return '30-34 tahun';
        }
        if ($tahun >= 35 && $tahun <= 39) {
            return '35-39 tahun';
        }
        if ($tahun >= 40 && $tahun <= 44) {
            return '40-44 tahun';
        }
        if ($tahun >= 45 && $tahun <= 49) {
            return '45-49 tahun';
        }
        if ($tahun >= 50 && $tahun <= 54) {
            return '50-54 tahun';
        }
        if ($tahun >= 55 && $tahun <= 59) {
            return '55-59 tahun';
        }
        if ($tahun >= 60 && $tahun <= 64) {
            return '60-64 tahun';
        }
        if ($tahun >= 65 && $tahun <= 69) {
            return '65-69 tahun';
        }
        if ($tahun >= 70 && $tahun <= 74) {
            return '70-74 tahun';
        }
        if ($tahun >= 75 && $tahun <= 79) {
            return '75-79 tahun';
        }
        if ($tahun >= 80 && $tahun <= 84) {
            return '80-84 tahun';
        }
        if ($tahun >= 85) {
            return '≥85 tahun';
        }
        return '';
    }

    public function totalHariLamaInap($tanggalMasuk, $tanggalKeluar)
    {
        $masuk = new DateTime((new DateTime($tanggalMasuk))->format('Y-m-d'));
        $keluar = new DateTime((new DateTime($tanggalKeluar))->format('Y-m-d'));

        return max(1, $masuk->diff($keluar)->days);
    }

    public function faritas($kelahiranKe, $g, $p, $a)
    {
        if ($kelahiranKe !== null & $g !== null && $p !== null && $a !== null) {
            return 'Kelahiran ke: ' . $kelahiranKe . ', G: ' . $g . ', P: ' . $p . ', A: ' . $a;
        }

        return null;
    }
}
