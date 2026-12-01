<?php

namespace App\Services;

use DateTime;

class ValidasiService
{
    private function response400($message, $post, $dt = false)
    {
        $response = [
            'message' => $message,
        ];

        if ($dt) {
            $response = array_merge($response, [
                'draw'            => intval($post['draw']),
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => [],
                'extra'           => null,
            ]);
        }

        return [
            'response' => $response,
            'code'     => 400,
        ];
    }

    public function tanggal($post, $diff, $dt = false)
    {
        if ($post['tanggalAwal'] === 'semua' && $post['tanggalAkhir'] === 'semua') {
            return $this->response400('Filter tanggal tidak valid', $post, $dt);
        }
        $tanggalDiff = new DateTime($post['tanggalAwal'])->diff(new DateTime($post['tanggalAkhir']));
        if ($tanggalDiff->days > 40) {
            return $this->response400('Rentang tanggal maksimal 40 hari', $post, $dt);
        }
    }

    public function tanggalMasuk($post, $diff, $dt = false)
    {
        if ($post['tanggalMasukAwal'] === 'semua' && $post['tanggalMasukAkhir'] === 'semua' && $post['tanggalKeluarAwal'] === 'semua' && $post['tanggalKeluarAkhir'] === 'semua') {
            return $this->response400('Filter tanggal tidak valid', $post, $dt);
        }
        if ($post['tanggalMasukAwal'] !== 'semua' && $post['tanggalMasukAkhir'] !== 'semua') {
            $tanggalMasukDiff = new DateTime($post['tanggalMasukAwal'])->diff(new DateTime($post['tanggalMasukAkhir']));
            if ($tanggalMasukDiff->days > 40) {
                return $this->response400('Rentang tanggal masuk maksimal 40 hari', $post, $dt);
            }
        }
    }

    public function tanggalKeluar($post, $diff, $dt = false)
    {
        if ($post['tanggalKeluarAwal'] !== 'semua' && $post['tanggalKeluarAkhir'] !== 'semua') {
            $tanggalKeluarDiff = new DateTime($post['tanggalKeluarAwal'])->diff(new DateTime($post['tanggalKeluarAkhir']));
            if ($tanggalKeluarDiff->days > 40) {
                return $this->response400('Rentang tanggal keluar maksimal 40 hari', $post, $dt);
            }
        }
    }

    public function poliklinik($post, $dt = false)
    {
        if (count($post['poliklinik'] ?? []) < 1) {
            return $this->response400('Poliklinik belum dipilih', $post, $dt);
        }
    }

    public function ruangan($post, $dt = false)
    {
        if (count($post['ruangan'] ?? []) < 1) {
            return $this->response400('Ruangan belum dipilih', $post, $dt);
        }
    }

    public function dokter($post, $dt = false)
    {
        if (count($post['dokter'] ?? []) < 1) {
            return $this->response400('Dokter belum dipilih', $post, $dt);
        }
    }

    public function penjamin($post, $dt = false)
    {
        if (count($post['penjamin'] ?? []) < 1) {
            return $this->response400('Cara bayar belum dipilih', $post, $dt);
        }
    }

    public function statusRegistrasi($post, $dt = false)
    {
        if (count($post['statusRegistrasi'] ?? []) < 1) {
            return $this->response400('Status registrasi belum dipilih', $post, $dt);
        }
    }

    public function statusKamarInap($post, $dt = false)
    {
        if (count($post['statusKamarInap'] ?? []) < 1) {
            return $this->response400('Status keluar belum dipilih', $post, $dt);
        }
    }

    public function statusMappingRi($post, $dt = false)
    {
        if (count($post['statusMappingRi'] ?? []) < 1) {
            return $this->response400('Status mapping belum dipilih', $post, $dt);
        }
    }

    public function statusRawatGabung($post, $dt = false)
    {
        if (count($post['statusRawatGabung'] ?? []) < 1) {
            return $this->response400('Status rawat gabung belum dipilih', $post, $dt);
        }
    }
}
