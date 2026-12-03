<?php

namespace App\Models\PengolahanData;

use App\Models\BaseModel;

class MappingRiGabungModel extends BaseModel
{
    protected $DBGroup = 'sik';

    protected function queryDatatable($params)
    {
        return "SELECT
                kamar_inap.no_rawat AS no_rawat,
                reg_periksa.no_rkm_medis AS no_rm,
                bangsal.nm_bangsal AS ruangan_nama,
                TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) AS dt_masuk,
                TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar) AS dt_keluar,
                penjab.png_jawab AS cara_bayar,
                kamar_inap.stts_pulang AS status_keluar,
                IF(COUNT(ranap_gabung.no_rawat) > 0, IF(rsuph_rm_mapping_kamar_inap_gabung.id IS NULL, 'Perlu dimapping', 'Sudah dimapping'), 'Tidak perlu dimapping') AS status_mapping,
                IF(COUNT(ranap_gabung.no_rawat) > 0, IF(rsuph_rm_mapping_kamar_inap_gabung.id IS NULL, 'Belum', COALESCE(rsuph_rm_mapping_kamar_inap_gabung.no_rawat, '-')), '-') AS mapping_no_rawat,
                IF(COUNT(ranap_gabung.no_rawat) > 0, IF(rsuph_rm_mapping_kamar_inap_gabung.id IS NULL, 'Belum', IF(rsuph_rm_mapping_kamar_inap_gabung.is_gabung = 1, 'Digabungkan', 'Tidak digabungkan')), 'Tidak digabungkan') AS mapping_status_rawat_gabung,
                ROW_NUMBER() OVER (PARTITION BY kamar_inap.no_rawat ORDER BY TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) ASC) AS rank_bed,
                COUNT(kamar_inap.no_rawat) OVER (PARTITION BY kamar_inap.no_rawat) AS jumlah_bed,
                CAST(CONCAT_WS(CHAR(10),
                    CASE WHEN TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) IS NULL THEN CONCAT('• ', 'Tanggal dan jam masuk tidak diisi') END,
                    CASE WHEN kamar_inap.stts_pulang != '-' AND TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar) IS NULL THEN CONCAT('• ', 'Tanggal dan jam keluar tidak diisi') END,
                    CASE WHEN TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) != LAG(TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar)) OVER (PARTITION BY kamar_inap.no_rawat ORDER BY TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) ASC) THEN CONCAT('• ', 'Tanggal dan jam masuk tidak sama dengan tanggal dan jam keluar kamar sebelumnya') END,
                    CASE WHEN TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar) != LEAD(TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk)) OVER (PARTITION BY kamar_inap.no_rawat ORDER BY TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) ASC) THEN CONCAT('• ', 'Tanggal dan jam keluar tidak sama dengan tanggal dan jam masuk kamar berikutnya') END,
                    CASE WHEN COUNT(kamar_inap.no_rawat) OVER (PARTITION BY kamar_inap.no_rawat) > 1 AND ROW_NUMBER() OVER (PARTITION BY kamar_inap.no_rawat ORDER BY TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) ASC) < COUNT(kamar_inap.no_rawat) OVER (PARTITION BY kamar_inap.no_rawat) AND kamar_inap.stts_pulang != 'Pindah Kamar' THEN CONCAT('• ', 'Kamar inap selain terakhir seharusnya cara keluar ''Pindah Kamar''') END,
                    CASE WHEN COUNT(kamar_inap.no_rawat) OVER (PARTITION BY kamar_inap.no_rawat) > 1 AND ROW_NUMBER() OVER (PARTITION BY kamar_inap.no_rawat ORDER BY TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) ASC) = COUNT(kamar_inap.no_rawat) OVER (PARTITION BY kamar_inap.no_rawat) AND kamar_inap.stts_pulang = 'Pindah Kamar' THEN CONCAT('• ', 'Kamar inap terakhir seharusnya cara keluar bukan ''Pindah Kamar''') END,
                    CASE WHEN TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar) IS NOT NULL AND TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar) < TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) THEN CONCAT('• ', 'Tanggal dan jam keluar mundur dari tanggal dan jam masuk') END
                    ) AS CHAR) AS catatan,
                rsuph_rm_mapping_kamar_inap_gabung.id AS id_mapping,
                rsuph_rm_mapping_kamar_inap_gabung.is_gabung AS mapping_is_gabung
            FROM kamar_inap
            LEFT JOIN reg_periksa ON reg_periksa.no_rawat = kamar_inap.no_rawat
            LEFT JOIN kamar ON kamar.kd_kamar = kamar_inap.kd_kamar
            LEFT JOIN bangsal ON bangsal.kd_bangsal = kamar.kd_bangsal
            LEFT JOIN ranap_gabung ON ranap_gabung.no_rawat = kamar_inap.no_rawat
            LEFT JOIN penjab ON penjab.kd_pj = reg_periksa.kd_pj
            LEFT JOIN reg_periksa AS reg_bayi ON reg_bayi.no_rawat = ranap_gabung.no_rawat2
            LEFT JOIN rsuph_rm_mapping_kamar_inap_gabung ON rsuph_rm_mapping_kamar_inap_gabung.ki_no_rawat = kamar_inap.no_rawat AND rsuph_rm_mapping_kamar_inap_gabung.ki_tgl_masuk = kamar_inap.tgl_masuk AND rsuph_rm_mapping_kamar_inap_gabung.ki_jam_masuk = kamar_inap.jam_masuk
            WHERE
                (:tanggalMasukAwal: = 'semua' OR kamar_inap.tgl_masuk >= :tanggalMasukAwal:)
                AND (:tanggalMasukAkhir: = 'semua' OR kamar_inap.tgl_masuk <= :tanggalMasukAkhir:)
                AND (:tanggalKeluarAwal: = 'semua' OR kamar_inap.tgl_keluar >= :tanggalKeluarAwal:)
                AND (:tanggalKeluarAkhir: = 'semua' OR kamar_inap.tgl_keluar <= :tanggalKeluarAkhir:)
                AND bangsal.kd_bangsal IN (" . implode(',', $params['inRuangan']) . ")
                AND reg_periksa.kd_pj IN (" . implode(',', $params['inPenjamin']) . ")
                AND kamar_inap.stts_pulang IN (" . implode(',', $params['inStatusKamarInap']) . ")
            GROUP BY kamar_inap.no_rawat, kamar_inap.tgl_masuk, kamar_inap.jam_masuk
            HAVING IF(COUNT(ranap_gabung.no_rawat) > 0, IF(rsuph_rm_mapping_kamar_inap_gabung.id IS NULL, 'Perlu dimapping', 'Sudah dimapping'), 'Tidak perlu dimapping') IN (" . implode(',', $params['inStatusMappingRi']) . ")
                AND IF(COUNT(ranap_gabung.no_rawat) > 0, IF(rsuph_rm_mapping_kamar_inap_gabung.id IS NULL, 'Belum', IF(rsuph_rm_mapping_kamar_inap_gabung.is_gabung = 1, 'Digabungkan', 'Tidak digabungkan')), 'Tidak digabungkan') IN (" . implode(',', $params['inStatusRawatGabung']) . ")
            ORDER BY kamar_inap.tgl_masuk ASC, kamar_inap.jam_masuk ASC";
    }

    protected function params($post)
    {
        $tanggalMasukKeluar = $this->paramsTanggalMasukKeluar($post);
        $ruangan            = $this->paramsRuangan($post);
        $penjamin           = $this->paramsPenjamin($post);
        $statusKamarInap    = $this->paramsStatusKamarInap($post);
        $statusMappingRi    = $this->paramsStatusMappingRi($post);
        $statusRawatGabung  = $this->paramsStatusRawatGabung($post);

        return [
            'params'              => array_merge(
                $tanggalMasukKeluar,
                $ruangan['params'],
                $penjamin['params'],
                $statusKamarInap['params'],
                $statusMappingRi['params'],
                $statusRawatGabung['params'],
            ),
            'inRuangan'           => $ruangan['in'],
            'inPenjamin'          => $penjamin['in'],
            'inStatusKamarInap'   => $statusKamarInap['in'],
            'inStatusMappingRi'   => $statusMappingRi['in'],
            'inStatusRawatGabung' => $statusRawatGabung['in'],
        ];
    }

    public function datatable($post)
    {
        $params = $this->params($post);

        $query = $this->db->query($this->queryDatatable($params), $params['params']);
        $data  = $query->getResultArray();
        $count = count($data);
        $data  = array_slice($data, (int) ($post['start'] ?? 0), (int) ($post['length'] ?? 10));

        foreach ($data as $key => &$row) {
            $row['id'] = hashids_encode($row['no_rawat']);
        }
        unset($row);

        return [
            'countAll'      => $count,
            'countFiltered' => $count,
            'data'          => array_values($data),
        ];
    }

    public function show($noRawat, $statusGabung)
    {
        if ($statusGabung == 'non-gabung') {
            $resNoRawatRm = $this->db->table('kamar_inap')
                ->select([
                    "CONCAT(kamar_inap.no_rawat, ' (', reg_periksa.no_rkm_medis, ')') AS pasien",
                ])
                ->join('reg_periksa', 'reg_periksa.no_rawat = kamar_inap.no_rawat', 'left')
                ->where('kamar_inap.no_rawat', $noRawat)
                ->groupBy('kamar_inap.no_rawat')
                ->get()
                ->getFirstRow();

            $resKamarInap = $this->db->table('kamar_inap')
                ->select([
                    'kamar_inap.no_rawat AS no_rawat',
                    'kamar_inap.kd_kamar AS kode_kamar',
                    'kamar_inap.diagnosa_awal AS diagnosa_awal',
                    'kamar_inap.stts_pulang AS status_keluar',
                    'kamar_inap.tgl_masuk AS tanggal_masuk',
                    'kamar_inap.jam_masuk AS jam_masuk',
                    'kamar_inap.tgl_keluar AS tanggal_keluar',
                    'kamar_inap.jam_keluar AS jam_keluar',
                    "CAST(CONCAT_WS(CHAR(10),
                        CASE WHEN TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) IS NULL THEN CONCAT('• ', 'Tanggal dan jam masuk tidak diisi') END,
                        CASE WHEN kamar_inap.stts_pulang != '-' AND TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar) IS NULL THEN CONCAT('• ', 'Tanggal dan jam keluar tidak diisi') END,
                        CASE WHEN TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) != LAG(TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar)) OVER (PARTITION BY kamar_inap.no_rawat ORDER BY TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) ASC) THEN CONCAT('• ', 'Tanggal dan jam masuk tidak sama dengan tanggal dan jam keluar kamar sebelumnya') END,
                        CASE WHEN TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar) != LEAD(TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk)) OVER (PARTITION BY kamar_inap.no_rawat ORDER BY TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) ASC) THEN CONCAT('• ', 'Tanggal dan jam keluar tidak sama dengan tanggal dan jam masuk kamar berikutnya') END,
                        CASE WHEN COUNT(kamar_inap.no_rawat) OVER (PARTITION BY kamar_inap.no_rawat) > 1 AND ROW_NUMBER() OVER (PARTITION BY kamar_inap.no_rawat ORDER BY TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) ASC) < COUNT(kamar_inap.no_rawat) OVER (PARTITION BY kamar_inap.no_rawat) AND kamar_inap.stts_pulang != 'Pindah Kamar' THEN CONCAT('• ', 'Kamar inap selain terakhir seharusnya cara keluar ''Pindah Kamar''') END,
                        CASE WHEN COUNT(kamar_inap.no_rawat) OVER (PARTITION BY kamar_inap.no_rawat) > 1 AND ROW_NUMBER() OVER (PARTITION BY kamar_inap.no_rawat ORDER BY TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) ASC) = COUNT(kamar_inap.no_rawat) OVER (PARTITION BY kamar_inap.no_rawat) AND kamar_inap.stts_pulang = 'Pindah Kamar' THEN CONCAT('• ', 'Kamar inap terakhir seharusnya cara keluar bukan ''Pindah Kamar''') END,
                        CASE WHEN TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar) IS NOT NULL AND TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar) < TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) THEN CONCAT('• ', 'Tanggal dan jam keluar mundur dari tanggal dan jam masuk') END
                    ) AS CHAR) AS catatan",
                ])
                ->where('kamar_inap.no_rawat', $noRawat)
                ->orderBy('TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk)', 'asc', false)
                ->get()
                ->getResult();
        } else if ($statusGabung == 'gabung') {
            $resNoRawatRm = $this->db->table('kamar_inap')
                ->select([
                    "CONCAT(kamar_inap.no_rawat, ' (', reg_periksa.no_rkm_medis, ')') AS pasien",
                    "GROUP_CONCAT(DISTINCT(CONCAT(ranap_gabung.no_rawat2, ' (', reg_bayi.no_rkm_medis, ')')) SEPARATOR ', ') AS bayi",
                ])
                ->join('reg_periksa', 'reg_periksa.no_rawat = kamar_inap.no_rawat', 'left')
                ->join('ranap_gabung', 'ranap_gabung.no_rawat = kamar_inap.no_rawat', 'left')
                ->join('reg_periksa AS reg_bayi', 'reg_bayi.no_rawat = ranap_gabung.no_rawat2', 'left')
                ->where('kamar_inap.no_rawat', $noRawat)
                ->groupBy('kamar_inap.no_rawat')
                ->get()
                ->getFirstRow();

            $resKamarInap = $this->db->table('kamar_inap')
                ->select([
                    'kamar_inap.no_rawat AS no_rawat',
                    'kamar_inap.kd_kamar AS kode_kamar',
                    'kamar_inap.diagnosa_awal AS diagnosa_awal',
                    'kamar_inap.stts_pulang AS status_keluar',
                    'kamar_inap.tgl_masuk AS tanggal_masuk',
                    'kamar_inap.jam_masuk AS jam_masuk',
                    'kamar_inap.tgl_keluar AS tanggal_keluar',
                    'kamar_inap.jam_keluar AS jam_keluar',
                    "CAST(CONCAT_WS(CHAR(10),
                        CASE WHEN TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) IS NULL THEN CONCAT('• ', 'Tanggal dan jam masuk tidak diisi') END,
                        CASE WHEN kamar_inap.stts_pulang != '-' AND TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar) IS NULL THEN CONCAT('• ', 'Tanggal dan jam keluar tidak diisi') END,
                        CASE WHEN TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) != LAG(TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar)) OVER (PARTITION BY kamar_inap.no_rawat ORDER BY TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) ASC) THEN CONCAT('• ', 'Tanggal dan jam masuk tidak sama dengan tanggal dan jam keluar kamar sebelumnya') END,
                        CASE WHEN TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar) != LEAD(TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk)) OVER (PARTITION BY kamar_inap.no_rawat ORDER BY TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) ASC) THEN CONCAT('• ', 'Tanggal dan jam keluar tidak sama dengan tanggal dan jam masuk kamar berikutnya') END,
                        CASE WHEN COUNT(kamar_inap.no_rawat) OVER (PARTITION BY kamar_inap.no_rawat) > 1 AND ROW_NUMBER() OVER (PARTITION BY kamar_inap.no_rawat ORDER BY TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) ASC) < COUNT(kamar_inap.no_rawat) OVER (PARTITION BY kamar_inap.no_rawat) AND kamar_inap.stts_pulang != 'Pindah Kamar' THEN CONCAT('• ', 'Kamar inap selain terakhir seharusnya cara keluar ''Pindah Kamar''') END,
                        CASE WHEN COUNT(kamar_inap.no_rawat) OVER (PARTITION BY kamar_inap.no_rawat) > 1 AND ROW_NUMBER() OVER (PARTITION BY kamar_inap.no_rawat ORDER BY TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) ASC) = COUNT(kamar_inap.no_rawat) OVER (PARTITION BY kamar_inap.no_rawat) AND kamar_inap.stts_pulang = 'Pindah Kamar' THEN CONCAT('• ', 'Kamar inap terakhir seharusnya cara keluar bukan ''Pindah Kamar''') END,
                        CASE WHEN TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar) IS NOT NULL AND TIMESTAMP(kamar_inap.tgl_keluar, kamar_inap.jam_keluar) < TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk) THEN CONCAT('• ', 'Tanggal dan jam keluar mundur dari tanggal dan jam masuk') END
                    ) AS CHAR) AS catatan",
                    'rsuph_rm_mapping_kamar_inap_gabung.id AS id_mapping',
                    'rsuph_rm_mapping_kamar_inap_gabung.no_rawat AS mapping_no_rawat',
                    'rsuph_rm_mapping_kamar_inap_gabung.is_gabung AS mapping_is_gabung',
                ])
                ->join('rsuph_rm_mapping_kamar_inap_gabung', 'rsuph_rm_mapping_kamar_inap_gabung.ki_no_rawat = kamar_inap.no_rawat AND rsuph_rm_mapping_kamar_inap_gabung.ki_tgl_masuk = kamar_inap.tgl_masuk AND rsuph_rm_mapping_kamar_inap_gabung.ki_jam_masuk = kamar_inap.jam_masuk', 'left')
                ->where('kamar_inap.no_rawat', $noRawat)
                ->orderBy('TIMESTAMP(kamar_inap.tgl_masuk, kamar_inap.jam_masuk)', 'asc', false)
                ->get()
                ->getResult();
        }

        return (object) [
            'noRawatRm' => $resNoRawatRm ?? null,
            'kamarInap' => $resKamarInap ?? null,
        ];
    }

    public function ubah($data, $type)
    {
        if ($type == 'tanggal-masuk') {
            $update = [
                'kamar_inap.tgl_masuk' => $data['update'],
            ];
        } else if ($type == 'jam-masuk') {
            $update = [
                'kamar_inap.jam_masuk' => $data['update'],
            ];
        } else if ($type == 'tanggal-keluar') {
            $update = [
                'kamar_inap.tgl_keluar' => $data['update'],
            ];
        } else if ($type == 'jam-keluar') {
            $update = [
                'kamar_inap.jam_keluar' => $data['update'],
            ];
        }

        $this->db->table('kamar_inap')
            ->where('kamar_inap.no_rawat', $data['noRawat'])
            ->where('kamar_inap.tgl_masuk', $data['tanggalMasuk'])
            ->where('kamar_inap.jam_masuk', $data['jamMasuk'])
            ->update($update);
        if ($this->db->affectedRows() > 0) {
            service('logService')->query($this->db->getLastQuery());
            return true;
        }

        return false;
    }

    public function tambahMapping($data)
    {
        if ($data['idMapping']) {
            $this->db->table('rsuph_rm_mapping_kamar_inap_gabung')
                ->where('rsuph_rm_mapping_kamar_inap_gabung.ki_no_rawat', $data['noRawat'])
                ->where('rsuph_rm_mapping_kamar_inap_gabung.ki_tgl_masuk', $data['tanggalMasuk'])
                ->where('rsuph_rm_mapping_kamar_inap_gabung.ki_jam_masuk', $data['jamMasuk'])
                ->where('rsuph_rm_mapping_kamar_inap_gabung.id', $data['idMapping'])
                ->update([
                    'rsuph_rm_mapping_kamar_inap_gabung.no_rawat'  => $data['mappingNoRawat'],
                    'rsuph_rm_mapping_kamar_inap_gabung.is_gabung' => $data['mappingIsGabung'],
                ]);
            if ($this->db->affectedRows() > 0) {
                service('logService')->query($this->db->getLastQuery(), $data['idMapping']);
                return true;
            }
        } else {
            $this->db->table('rsuph_rm_mapping_kamar_inap_gabung')
                ->insert([
                    'rsuph_rm_mapping_kamar_inap_gabung.ki_no_rawat'  => $data['noRawat'],
                    'rsuph_rm_mapping_kamar_inap_gabung.ki_tgl_masuk' => $data['tanggalMasuk'],
                    'rsuph_rm_mapping_kamar_inap_gabung.ki_jam_masuk' => $data['jamMasuk'],
                    'rsuph_rm_mapping_kamar_inap_gabung.no_rawat'     => $data['mappingNoRawat'],
                    'rsuph_rm_mapping_kamar_inap_gabung.is_gabung'    => $data['mappingIsGabung'],
                ]);
            if ($this->db->affectedRows() > 0) {
                service('logService')->query($this->db->getLastQuery(), $this->db->insertID());
                return true;
            }
        }

        return false;
    }
}
