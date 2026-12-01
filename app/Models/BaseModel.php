<?php

namespace App\Models;

use CodeIgniter\Model;

class BaseModel extends Model
{
    protected $DBGroup = 'sik';

    protected function paramsTanggal($post)
    {
        return [
            'tanggalAwal'  => $post['tanggalAwal'],
            'tanggalAkhir' => $post['tanggalAkhir'],
        ];
    }

    protected function paramsTanggalMasukKeluar($post)
    {
        return [
            'tanggalMasukAwal'   => $post['tanggalMasukAwal'],
            'tanggalMasukAkhir'  => $post['tanggalMasukAkhir'],
            'tanggalKeluarAwal'  => $post['tanggalKeluarAwal'],
            'tanggalKeluarAkhir' => $post['tanggalKeluarAkhir'],
        ];
    }

    protected function paramsPoliklinik($post)
    {
        $params = [];
        $in = [];

        foreach ($post['poliklinik'] as $i => $poliklinik) {
            $key = "poliklinik$i";
            $in[] = ":$key:";
            $params[$key] = $poliklinik;
        }

        return [
            'params' => $params,
            'in'     => $in,
        ];
    }

    protected function paramsRuangan($post)
    {
        $params = [];
        $in = [];

        foreach ($post['ruangan'] as $i => $ruangan) {
            $key = "ruangan$i";
            $in[] = ":$key:";
            $params[$key] = $ruangan;
        }

        return [
            'params' => $params,
            'in'     => $in,
        ];
    }

    protected function paramsDokter($post)
    {
        $params = [];
        $in = [];

        foreach ($post['dokter'] as $i => $dokter) {
            $key = "dokter$i";
            $in[] = ":$key:";
            $params[$key] = $dokter;
        }

        return [
            'params' => $params,
            'in'     => $in,
        ];
    }

    protected function paramsHavingDokter($post)
    {
        $params = [];
        $having = [];

        foreach ($post['dokter'] as $i => $dokter) {
            $key = "dokter$i";
            $having[] = "COALESCE(GROUP_CONCAT(DISTINCT dpjp_ranap.kd_dokter), 'kosong') LIKE :$key:";
            $params[$key] = "%$dokter%";
        }

        return [
            'params' => $params,
            'having' => $having,
        ];
    }

    protected function paramsPenjamin($post)
    {
        $params = [];
        $in = [];

        foreach ($post['penjamin'] as $i => $penjamin) {
            $key = "penjamin$i";
            $in[] = ":$key:";
            $params[$key] = $penjamin;
        }

        return [
            'params' => $params,
            'in'     => $in,
        ];
    }

    protected function paramsStatusRegistrasi($post)
    {
        $params = [];
        $in = [];

        foreach ($post['statusRegistrasi'] as $i => $statusRegistrasi) {
            $key = "statusRegistrasi$i";
            $in[] = ":$key:";
            $params[$key] = $statusRegistrasi;
        }

        return [
            'params' => $params,
            'in'     => $in,
        ];
    }

    protected function paramsStatusKamarInap($post)
    {
        $params = [];
        $in = [];

        foreach ($post['statusKamarInap'] as $i => $statusKamarInap) {
            $key = "statusKamarInap$i";
            $in[] = ":$key:";
            $params[$key] = $statusKamarInap;
        }

        return [
            'params' => $params,
            'in'     => $in,
        ];
    }

    protected function paramsStatusMappingRi($post)
    {
        $params = [];
        $in = [];

        foreach ($post['statusMappingRi'] as $i => $statusMappingRi) {
            $key = "statusMappingRi$i";
            $in[] = ":$key:";
            $params[$key] = $statusMappingRi;
        }

        return [
            'params' => $params,
            'in'     => $in,
        ];
    }

    protected function paramsStatusRawatGabung($post)
    {
        $params = [];
        $in = [];

        foreach ($post['statusRawatGabung'] as $i => $statusRawatGabung) {
            $key = "statusRawatGabung$i";
            $in[] = ":$key:";
            $params[$key] = $statusRawatGabung;
        }

        return [
            'params' => $params,
            'in'     => $in,
        ];
    }
}
