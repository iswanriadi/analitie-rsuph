<?php

namespace App\Models;

use CodeIgniter\Model;

class ReferensiModel extends Model
{
    protected $DBGroup = 'sik';

    public function poliklinik()
    {
        return $this->db->table('poliklinik')
            ->select([
                'DISTINCT(poliklinik.kd_poli) AS id',
                'poliklinik.nm_poli AS nama',
                'poliklinik.status AS status',
            ])
            ->where('poliklinik.kd_poli !=', 'IGDK')
            ->orderBy('poliklinik.nm_poli', 'asc')
            ->get()
            ->getResultArray();
    }

    public function poliklinikWhereIn($data)
    {
        if (empty($data)) {
            return '';
        }

        $result = $this->db->table('poliklinik')
            ->select([
                'DISTINCT(poliklinik.nm_poli) AS nama',
            ])
            ->whereIn('poliklinik.kd_poli', $data)
            ->orderBy('poliklinik.nm_poli', 'ASC')
            ->get()
            ->getResultArray();

        return implode(', ', array_column($result, 'nama'));
    }

    public function ruangan()
    {
        return $this->db->table('kamar')
            ->select([
                'DISTINCT(kamar.kd_bangsal) AS id',
                'bangsal.nm_bangsal AS nama',
                'bangsal.status AS status',
            ])
            ->join('bangsal', 'bangsal.kd_bangsal = kamar.kd_bangsal', 'left')
            ->orderBy('bangsal.nm_bangsal', 'asc')
            ->get()
            ->getResultArray();
    }

    public function ruanganWhereIn($data)
    {
        if (empty($data)) {
            return '';
        }

        $result = $this->db->table('bangsal')
            ->select([
                'DISTINCT(bangsal.nm_bangsal) AS nama',
            ])
            ->whereIn('bangsal.kd_bangsal', $data)
            ->orderBy('bangsal.nm_bangsal', 'asc')
            ->get()
            ->getResultArray();

        return implode(', ', array_column($result, 'nama'));
    }

    public function dokter()
    {
        return $this->db->table('dokter')
            ->select([
                'DISTINCT(dokter.kd_dokter) AS id',
                'dokter.nm_dokter AS nama',
                'dokter.status AS status',
            ])
            ->orderBy('dokter.nm_dokter', 'asc')
            ->get()
            ->getResultArray();
    }

    public function dokterWhereIn($data)
    {
        if (empty($data)) {
            return '';
        }

        $result = $this->db->table('dokter')
            ->select([
                'DISTINCT(dokter.nm_dokter) AS nama',
            ])
            ->whereIn('dokter.kd_dokter', $data)
            ->orderBy('dokter.nm_dokter', 'asc')
            ->get()
            ->getResultArray();

        return implode(', ', array_column($result, 'nama'));
    }

    public function dokterWithKosong()
    {
        $data = $this->db->table('dokter')
            ->select([
                'DISTINCT(dokter.kd_dokter) AS id',
                'dokter.nm_dokter AS nama',
                'dokter.status AS status',
            ])
            ->orderBy('dokter.nm_dokter', 'asc')
            ->get()
            ->getResultArray();

        array_unshift($data, [
            'id'     => 'kosong',
            'nama'   => 'Tanpa Dokter',
            'status' => 1,
        ]);

        return $data;
    }

    public function dokterWithKosongWhereIn($data)
    {
        if (empty($data)) {
            return '';
        }

        $result = $this->db->table('dokter')
            ->select([
                'DISTINCT(dokter.nm_dokter) AS nama',
            ])
            ->whereIn('dokter.kd_dokter', $data)
            ->orderBy('dokter.nm_dokter', 'asc')
            ->get()
            ->getResultArray();

        $nama = array_column($result, 'nama');

        if (in_array('kosong', $data, true)) {
            array_unshift($nama, 'Tanpa Dokter');
        }

        return implode(', ', $nama);
    }

    public function penjamin()
    {
        return $this->db->table('penjab')
            ->select([
                'DISTINCT(penjab.kd_pj) AS id',
                'penjab.png_jawab AS nama',
                'penjab.status AS status',
            ])
            ->orderBy('penjab.png_jawab', 'asc')
            ->get()
            ->getResultArray();
    }

    public function penjaminWhereIn($data)
    {
        if (empty($data)) {
            return '';
        }

        $result = $this->db->table('penjab')
            ->select([
                'DISTINCT(penjab.png_jawab) AS nama',
            ])
            ->whereIn('penjab.kd_pj', $data)
            ->orderBy('penjab.png_jawab', 'asc')
            ->get()
            ->getResultArray();

        return implode(', ', array_column($result, 'nama'));
    }

    public function statusRegistrasi()
    {
        return $this->db->table('reg_periksa')
            ->select([
                'DISTINCT(reg_periksa.stts) AS id',
                'reg_periksa.stts AS nama',
                '1 AS status',
            ])
            ->orderBy('reg_periksa.stts', 'asc')
            ->get()
            ->getResultArray();
    }

    public function statusRegistrasiWhereIn($data)
    {
        if (empty($data)) {
            return '';
        }

        $result = $this->db->table('reg_periksa')
            ->select([
                'DISTINCT(reg_periksa.stts) AS nama',
            ])
            ->whereIn('reg_periksa.stts', $data)
            ->orderBy('reg_periksa.stts', 'asc')
            ->get()
            ->getResultArray();

        return implode(', ', array_column($result, 'nama'));
    }

    public function statusKamarInap()
    {
        return $this->db->table('kamar_inap')
            ->select([
                'DISTINCT(kamar_inap.stts_pulang) AS id',
                'kamar_inap.stts_pulang AS nama',
                '1 AS status',
            ])
            ->orderBy('kamar_inap.stts_pulang', 'asc')
            ->get()
            ->getResultArray();
    }

    public function statusKamarInapWhereIn($data)
    {
        if (empty($data)) {
            return '';
        }

        $result = $this->db->table('kamar_inap')
            ->select([
                'DISTINCT(kamar_inap.stts_pulang) AS nama',
            ])
            ->whereIn('kamar_inap.stts_pulang', $data)
            ->orderBy('kamar_inap.stts_pulang', 'asc')
            ->get()
            ->getResultArray();

        return implode(', ', array_column($result, 'nama'));
    }

    public function getNamaById($data, $id)
    {
        if ($id === 'semua') {
            return implode(', ', array_map(function ($row) {
                return $row['nama'];
            }, $data));
        }

        $filtered = array_filter($data, function ($row) use ($id) {
            return $row['id'] === $id;
        });
        return reset($filtered)['nama'] ?? null;
    }
}
