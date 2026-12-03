<?php

namespace App\Models\Laporan;

use App\Services\KamusService;
use CodeIgniter\Model;
use Config\Database;
use DateTime;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class SensusRiModel extends Model
{
    protected KamusService $kamusService;

    public function __construct()
    {
        $this->db           = Database::connect('sik');
        $this->kamusService = new KamusService();
    }

    public function jumlahTt($ruangan)
    {
        $builder = $this->db->table('rsuph_rm_setting_jumlah_tt')
            ->selectSum('rsuph_rm_setting_jumlah_tt.jumlah_tt');
        if ($ruangan !== 'semua') {
            $builder->where('rsuph_rm_setting_jumlah_tt.id_ruangan', $ruangan);
        }
        return $builder->get()->getRow()->jumlah_tt ?? 0;
    }

    public function data($tanggalAwal, $tanggalAkhir, $ruangan, $mode)
    {
        if ($mode === 'per-ruangan') {
            $table = 'v_rsuph_rm_kamar_inap_detail';
        } else if ($mode === 'total') {
            $table = 'v_rsuph_rm_kamar_inap_by_no_rawat_detail';
        }

        $builder = $this->db->table($table);
        if ($mode === 'per-ruangan' && $ruangan !== 'semua') {
            $builder->where("{$table}.id_ruangan", $ruangan);
        }

        $result = $builder
            ->groupStart()
            ->groupStart()
            ->where("DATE({$table}.dt_masuk) >=", $tanggalAwal)
            ->where("DATE({$table}.dt_masuk) <=", $tanggalAkhir)
            ->groupEnd()
            ->orGroupStart()
            ->where("DATE({$table}.dt_masuk) <", $tanggalAwal)
            ->groupStart()
            ->where("DATE({$table}.dt_keluar) >=", $tanggalAwal)
            ->orGroupStart()
            ->where("DATE({$table}.dt_keluar) IS NULL", null, false)
            ->where("{$table}.status_keluar", '-')
            ->groupEnd()
            ->groupEnd()
            ->groupEnd()
            ->groupEnd()
            ->orderBy("{$table}.dt_masuk", 'asc')
            ->orderBy("{$table}.no_rawat", 'asc')
            ->get()
            ->getResult();

        foreach ($result as $index => $row) {
            if (empty($row->dt_masuk ?? null) || empty($row->dt_keluar ?? null)) {
                $result[$index]->lama_dirawat = null;
                $result[$index]->hari_perawatan = null;
            } else {
                $masuk = new DateTime(new DateTime($row->dt_masuk)->format('Y-m-d'));
                $keluar = new DateTime(new DateTime($row->dt_keluar)->format('Y-m-d'));
                $selisihHari = ($masuk->diff($keluar))->d;
                $result[$index]->lama_dirawat = ($row->id_ruangan !== ($row->next_id_ruangan ?? null) && $selisihHari === 0 ? 1 : $selisihHari);
                $result[$index]->hari_perawatan = $selisihHari + 1;
            }

            $result[$index]->meninggal_l_48 = '';
            if ($row->status_keluar === 'Meninggal' && $row->jenis_kelamin === 'L' && ((new DateTime($row->dt_keluar)->getTimestamp() - new DateTime($row->dt_masuk)->getTimestamp()) / 3600) <= 48) {
                $result[$index]->meninggal_l_48 = 'Ya';
            }
            $result[$index]->meninggal_p_48 = '';
            if ($row->status_keluar === 'Meninggal' && $row->jenis_kelamin === 'P' && ((new DateTime($row->dt_keluar)->getTimestamp() - new DateTime($row->dt_masuk)->getTimestamp()) / 3600) <= 48) {
                $result[$index]->meninggal_p_48 = 'Ya';
            }
            $result[$index]->meninggal_l_setelah_48 = '';
            if ($row->status_keluar === 'Meninggal' && $row->jenis_kelamin === 'L' && ((new DateTime($row->dt_keluar)->getTimestamp() - new DateTime($row->dt_masuk)->getTimestamp()) / 3600) > 48) {
                $result[$index]->meninggal_l_setelah_48 = 'Ya';
            }
            $result[$index]->meninggal_p_setelah_48 = '';
            if ($row->status_keluar === 'Meninggal' && $row->jenis_kelamin === 'P' && ((new DateTime($row->dt_keluar)->getTimestamp() - new DateTime($row->dt_masuk)->getTimestamp()) / 3600) > 48) {
                $result[$index]->meninggal_p_setelah_48 = 'Ya';
            }
        }

        return $result;
    }

    public function dataRows($data, $mode)
    {
        $rows = [];
        foreach ($data as $index => $row) {
            $rows[] = [
                $index + 1,
                $row->no_rawat,
                $row->no_rm,
                $row->ruangan_nama,
                $row->kelas,
                $row->id_bed,
                ($mode === 'per-ruangan' ? "{$row->rank_bed} dari {$row->total_bed}" : ($mode === 'total' ? "Gabungan {$row->total_bed} bed" : '')),
                Date::PHPToExcel($row->dt_masuk),
                Date::PHPToExcel($row->dt_keluar),
                $this->kamusService->jenisKelamin($row->jenis_kelamin),
                $row->cara_bayar_nama,
                '',
                $row->dokter_dpjp_nama,
                $row->lama_dirawat,
                $row->hari_perawatan,
                $row->status_keluar,
                $row->meninggal_l_48,
                $row->meninggal_p_48,
                $row->meninggal_l_setelah_48,
                $row->meninggal_p_setelah_48,
                $row->prev_ruangan_nama ?? '',
                $row->prev_kelas ?? '',
                $row->prev_id_bed ?? '',
                $row->prev_dt_keluar ?? '',
                ($row->prev_id_bed ?? null === null ? '' : ($row->id_ruangan === $row->prev_id_ruangan && $row->kelas === $row->prev_kelas ? 'Sama' : 'Beda')),
                $row->next_ruangan_nama ?? '',
                $row->next_kelas ?? '',
                $row->next_id_bed ?? '',
                $row->next_dt_masuk ?? '',
                ($row->next_id_bed ?? null === null ? '' : ($row->id_ruangan === $row->next_id_ruangan && $row->kelas === $row->next_kelas ? 'Sama' : 'Beda')),
                $row->catatan,
                ($row->is_gabung === '1' ? 'Gabung' : 'Tidak Gabung'),
            ];
        }

        return $rows;
    }

    public function sensus($data, $tanggalAwal, $tanggalAkhir, $mode)
    {
        $data = array_values(array_filter($data, fn($row) => !($row->ruangan_nama === 'KENARI' && $row->kelas === 'Kelas 3')));

        $selectedRuangan = array_column($data, 'ruangan_nama', 'id_ruangan');
        asort($selectedRuangan);

        $template = [
            'pasien_masuk_awal'                    => 0,
            'pasien_masuk_baru'                    => 0,
            'pasien_masuk_pindahan'                => 0,
            'pasien_masuk'                         => 0,
            'pasien_keluar_dipindahkan'            => 0,
            'pasien_keluar_hidup'                  => 0,
            'pasien_keluar_dirujuk'                => 0,
            'pasien_keluar_pindah_rs'              => 0,
            'pasien_keluar_aps'                    => 0,
            'pasien_keluar_lainnya'                => 0,
            'pasien_keluar_meninggal_l_48'         => 0,
            'pasien_keluar_meninggal_p_48'         => 0,
            'pasien_keluar_meninggal_l_setelah_48' => 0,
            'pasien_keluar_meninggal_p_setelah_48' => 0,
            'pasien_keluar_non_meninggal'          => 0,
            'pasien_keluar_meninggal'              => 0,
            'pasien_keluar'                        => 0,
            'pasien_keluar_total_lama_dirawat'     => 0,
            'pasien_sisa'                          => 0,
            'pasien_sisa_vvip'                     => 0,
            'pasien_sisa_vip'                      => 0,
            'pasien_sisa_i'                        => 0,
            'pasien_sisa_ii'                       => 0,
            'pasien_sisa_iii'                      => 0,
            'pasien_sisa_tanpa_kelas'              => 0,
            'pasien_masuk_keluar_sama_hari'        => 0,
        ];
        $start = new DateTime($tanggalAwal);
        $end   = (new DateTime($tanggalAkhir))->modify('+1 day');
        while ($start < $end) {
            $tanggal = $start->format('Y-m-d');
            if ($mode === 'per-ruangan') {
                foreach ($selectedRuangan as $idRuangan => $namaRuangan) {
                    $dataSensus[$idRuangan][$tanggal] = [
                        'id_ruangan'   => $idRuangan,
                        'ruangan_nama' => $namaRuangan,
                        'tanggal'      => $tanggal,
                        ...$template,
                    ];
                }
            } else if ($mode === 'total') {
                $dataSensus[null][$tanggal] = [
                    'id_ruangan'   => null,
                    'ruangan_nama' => 'TOTAL',
                    'tanggal'      => $tanggal,
                    ...$template,
                ];
            }
            $start->modify('+1 day');
        }

        foreach ($data as $row) {
            $start = new DateTime($tanggalAwal);
            $end   = (new DateTime($tanggalAkhir))->modify('+1 day');
            while ($start < $end) {
                $tanggal       = $start->format('Y-m-d');
                $tanggalMasuk  = new DateTime($row->dt_masuk)->format('Y-m-d');
                $tanggalKeluar = new DateTime($row->dt_keluar)->format('Y-m-d');
                if ($mode === 'per-ruangan') {
                    $idRuangan = $row->id_ruangan;
                } else if ($mode === 'total') {
                    $idRuangan = null;
                }

                $isMasuk = false;
                if ($tanggalMasuk < $tanggal && ($tanggalKeluar >= $tanggal || $tanggalKeluar === null)) {
                    $dataSensus[$idRuangan][$tanggal]['pasien_masuk_awal']++;
                    $isMasuk = true;
                } else if ($tanggalMasuk === $tanggal && ($row->prev_id_bed ?? null) === null) {
                    $dataSensus[$idRuangan][$tanggal]['pasien_masuk_baru']++;
                    $isMasuk = true;
                } else if ($tanggalMasuk === $tanggal && ($row->prev_id_bed ?? null) != null) {
                    $dataSensus[$idRuangan][$tanggal]['pasien_masuk_pindahan']++;
                    $isMasuk = true;
                }
                if ($isMasuk) {
                    $dataSensus[$idRuangan][$tanggal]['pasien_masuk']++;
                    $dataSensus[$idRuangan][$tanggal]['pasien_sisa']++;
                    if ($row->kelas === 'Kelas VVIP') {
                        $dataSensus[$idRuangan][$tanggal]['pasien_sisa_vvip']++;
                    } else if ($row->kelas === 'Kelas VIP') {
                        $dataSensus[$idRuangan][$tanggal]['pasien_sisa_vip']++;
                    } else if ($row->kelas === 'Kelas 1') {
                        $dataSensus[$idRuangan][$tanggal]['pasien_sisa_i']++;
                    } else if ($row->kelas === 'Kelas 2') {
                        $dataSensus[$idRuangan][$tanggal]['pasien_sisa_ii']++;
                    } else if ($row->kelas === 'Kelas 3') {
                        $dataSensus[$idRuangan][$tanggal]['pasien_sisa_iii']++;
                    } else {
                        $dataSensus[$idRuangan][$tanggal]['pasien_sisa_tanpa_kelas']++;
                    }
                }

                $isKeluarNonMeninggal = false;
                $isKeluarMeninggal = false;
                if ($tanggalKeluar == $tanggal && in_array($row->status_keluar, ['Pindah Kamar']) && ($row->next_id_bed ?? null) != null) {
                    $dataSensus[$idRuangan][$tanggal]['pasien_keluar_dipindahkan']++;
                    $isKeluarNonMeninggal = true;
                } else if ($tanggalKeluar == $tanggal && in_array($row->status_keluar, ['Sehat', 'Sembuh', 'Membaik', 'Atas Persetujuan Dokter', 'Lain-lain', 'Status Belum Lengkap'])) {
                    $dataSensus[$idRuangan][$tanggal]['pasien_keluar_hidup']++;
                    $isKeluarNonMeninggal = true;
                } else if ($tanggalKeluar == $tanggal && in_array($row->status_keluar, ['Rujuk'])) {
                    $dataSensus[$idRuangan][$tanggal]['pasien_keluar_dirujuk']++;
                    $isKeluarNonMeninggal = true;
                    // } else if ($tanggalKeluar == $tanggal && in_array($row->status_keluar, [])) {
                    //   $dataSensus[$idRuangan][$tanggal]['pasien_keluar_pindah_rs']++;
                    //   $isKeluarNonMeninggal = true;
                } else if ($tanggalKeluar == $tanggal && in_array($row->status_keluar, ['APS', 'Atas Permintaan Sendiri', 'Pulang Paksa'])) {
                    $dataSensus[$idRuangan][$tanggal]['pasien_keluar_aps']++;
                    $isKeluarNonMeninggal = true;
                } else if ($tanggalKeluar == $tanggal && in_array($row->status_keluar, ['Meninggal']) && $row->meninggal_l_48 == 'Ya') {
                    $dataSensus[$idRuangan][$tanggal]['pasien_keluar_meninggal_l_48']++;
                    $isKeluarMeninggal = true;
                } else if ($tanggalKeluar == $tanggal && in_array($row->status_keluar, ['Meninggal']) && $row->meninggal_p_48 == 'Ya') {
                    $dataSensus[$idRuangan][$tanggal]['pasien_keluar_meninggal_p_48']++;
                    $isKeluarMeninggal = true;
                } else if ($tanggalKeluar == $tanggal && in_array($row->status_keluar, ['Meninggal']) && $row->meninggal_l_setelah_48 == 'Ya') {
                    $dataSensus[$idRuangan][$tanggal]['pasien_keluar_meninggal_l_setelah_48']++;
                    $isKeluarMeninggal = true;
                } else if ($tanggalKeluar == $tanggal && in_array($row->status_keluar, ['Meninggal']) && $row->meninggal_p_setelah_48 == 'Ya') {
                    $dataSensus[$idRuangan][$tanggal]['pasien_keluar_meninggal_p_setelah_48']++;
                    $isKeluarMeninggal = true;
                } else if ($tanggalKeluar == $tanggal) {
                    $dataSensus[$idRuangan][$tanggal]['pasien_keluar_lainnya']++;
                    $isKeluarNonMeninggal = true;
                }
                if ($isKeluarNonMeninggal) {
                    $dataSensus[$idRuangan][$tanggal]['pasien_keluar_non_meninggal']++;
                }
                if ($isKeluarMeninggal) {
                    $dataSensus[$idRuangan][$tanggal]['pasien_keluar_meninggal']++;
                }
                if ($isKeluarNonMeninggal || $isKeluarMeninggal) {
                    $dataSensus[$idRuangan][$tanggal]['pasien_keluar']++;
                    $dataSensus[$idRuangan][$tanggal]['pasien_sisa']--;
                    if ($row->kelas == 'Kelas VVIP') {
                        $dataSensus[$idRuangan][$tanggal]['pasien_sisa_vvip']--;
                    } else if ($row->kelas == 'Kelas VIP') {
                        $dataSensus[$idRuangan][$tanggal]['pasien_sisa_vip']--;
                    } else if ($row->kelas == 'Kelas 1') {
                        $dataSensus[$idRuangan][$tanggal]['pasien_sisa_i']--;
                    } else if ($row->kelas == 'Kelas 2') {
                        $dataSensus[$idRuangan][$tanggal]['pasien_sisa_ii']--;
                    } else if ($row->kelas == 'Kelas 3') {
                        $dataSensus[$idRuangan][$tanggal]['pasien_sisa_iii']--;
                    } else {
                        $dataSensus[$idRuangan][$tanggal]['pasien_sisa_tanpa_kelas']--;
                    }
                    $dataSensus[$idRuangan][$tanggal]['pasien_keluar_total_lama_dirawat'] += $row->lama_dirawat;
                }

                if ($tanggalMasuk == $tanggalKeluar && $tanggalMasuk == $tanggal && $tanggalKeluar == $tanggal) {
                    $dataSensus[$idRuangan][$tanggal]['pasien_masuk_keluar_sama_hari']++;
                }

                $start->modify('+1 day');
            }
        }

        $sensus = [];
        foreach ($dataSensus as $rows) {
            foreach ($rows as $row) {
                $sensus[] = (object) $row;
            }
        }

        return $sensus;
    }

    public function sensusRows($sensus)
    {
        $rows = [];
        foreach ($sensus as $index => $row) {
            $rows[] = [
                $index + 1,
                $row->ruangan_nama,
                $row->tanggal,
                $row->pasien_masuk_awal,
                $row->pasien_masuk_baru,
                $row->pasien_masuk_pindahan,
                $row->pasien_masuk,
                $row->pasien_keluar_dipindahkan,
                $row->pasien_keluar_hidup,
                $row->pasien_keluar_dirujuk,
                $row->pasien_keluar_pindah_rs,
                $row->pasien_keluar_aps,
                $row->pasien_keluar_lainnya,
                $row->pasien_keluar_non_meninggal,
                $row->pasien_keluar_meninggal_l_48,
                $row->pasien_keluar_meninggal_p_48,
                $row->pasien_keluar_meninggal_l_setelah_48,
                $row->pasien_keluar_meninggal_p_setelah_48,
                $row->pasien_keluar_meninggal,
                $row->pasien_keluar,
                $row->pasien_sisa,
                $row->pasien_keluar_total_lama_dirawat,
                $row->pasien_masuk_keluar_sama_hari,
                $row->pasien_sisa,
                $row->pasien_sisa_vvip,
                $row->pasien_sisa_vip,
                $row->pasien_sisa_i,
                $row->pasien_sisa_ii,
                $row->pasien_sisa_iii,
                $row->pasien_sisa_tanpa_kelas,
            ];
        }

        return $rows;
    }

    public function rekap($data, $sensus, $tanggalAwal, $tanggalAkhir, $ruangan, $mode)
    {
        $lamaHari = (new DateTime($tanggalAwal))->diff(new DateTime($tanggalAkhir))->days + 1;

        if ($mode === 'per-ruangan') {
            $builder = $this->db->table('rsuph_rm_setting_jumlah_tt')
                ->select([
                    'rsuph_rm_setting_jumlah_tt.id_ruangan AS id_ruangan',
                    'bangsal.nm_bangsal AS ruangan_nama',
                    'rsuph_rm_setting_jumlah_tt.jumlah_tt AS jumlah_tt',
                ])
                ->join('bangsal', 'bangsal.kd_bangsal = rsuph_rm_setting_jumlah_tt.id_ruangan', 'left');
            if ($ruangan !== 'semua') {
                $builder->where([
                    'rsuph_rm_setting_jumlah_tt.id_ruangan' => $ruangan,
                ]);
            }
            $dataRekap = $builder
                ->orderBy('rsuph_rm_setting_jumlah_tt.id', 'asc')
                ->get()
                ->getResult();
        } else if ($mode === 'total') {
            $jumlahTt = $this->db->table('rsuph_rm_setting_jumlah_tt')
                ->selectSum('rsuph_rm_setting_jumlah_tt.jumlah_tt')
                ->get()->getRow()->jumlah_tt ?? 0;
            $dataRekap = [
                (object) [
                    'id_ruangan'   => null,
                    'ruangan_nama' => 'TOTAL',
                    'jumlah_tt'    => $jumlahTt,
                ]
            ];
        }

        $arrayDataRekap = [];
        foreach ($dataRekap as $row) {
            $row->jumlah_pasien_sisa                        = 0;
            $row->pasien_keluar_total_lama_dirawat          = 0;
            $row->jumlah_pasien_keluar                      = 0;
            $row->jumlah_pasien_keluar_meninggal_setelah_48 = 0;
            $row->jumlah_pasien_keluar_meninggal            = 0;
            $row->lama_hari                                 = $lamaHari;
            $arrayDataRekap[$row->id_ruangan]               = $row;
        }

        foreach ($sensus as $row) {
            if (!isset($arrayDataRekap[$row->id_ruangan])) {
                continue;
            }
            $temp = &$arrayDataRekap[$row->id_ruangan];
            $temp->jumlah_pasien_sisa                        += $row->pasien_sisa;
            $temp->pasien_keluar_total_lama_dirawat          += $row->pasien_keluar_total_lama_dirawat;
            $temp->jumlah_pasien_keluar                      += $row->pasien_keluar;
            $temp->jumlah_pasien_keluar_meninggal_setelah_48 += $row->pasien_keluar_meninggal_l_setelah_48 + $row->pasien_keluar_meninggal_p_setelah_48;
            $temp->jumlah_pasien_keluar_meninggal            += $row->pasien_keluar_meninggal;
        }

        $rekap = [];
        foreach ($arrayDataRekap as $row) {
            $rekap[] = (object) [
                'id_ruangan'   => $row->id_ruangan,
                'ruangan_nama' => $row->ruangan_nama,
                'jumlah_tt'    => $row->jumlah_tt,
                'bor'          => $this->bor($row),
                'los'          => $this->los($row),
                'toi'          => $this->toi($row),
                'bto'          => $this->bto($row),
                'ndr'          => $this->ndr($row),
                'gdr'          => $this->gdr($row),
            ];
        }

        return $rekap;
    }

    public function rekapRows($rekap)
    {
        $rows = [];
        foreach ($rekap as $index => $row) {
            $rows[] = [
                $index + 1,
                $row->ruangan_nama,
                $row->jumlah_tt,
                $row->bor,
                $row->los,
                $row->toi,
                $row->bto,
                $row->ndr,
                $row->gdr,
            ];
        }

        return $rows;
    }

    protected function format($value, $suffix = '')
    {
        return number_format($value, 2, ',', '.') . $suffix;
    }

    protected function bor($data)
    {
        if (!$data->jumlah_pasien_keluar || !$data->jumlah_tt || !$data->lama_hari) {
            return '';
        }

        return $this->format(($data->jumlah_pasien_sisa / ($data->jumlah_tt * $data->lama_hari)) * 100, ' %');
    }

    protected function los($data)
    {
        if (!$data->jumlah_pasien_keluar) {
            return '';
        }

        return $this->format($data->pasien_keluar_total_lama_dirawat / $data->jumlah_pasien_keluar, ' hari');
    }

    protected function toi($data)
    {
        if (!$data->jumlah_pasien_keluar) {
            return '';
        }

        return $this->format(((($data->jumlah_tt * $data->lama_hari) - $data->jumlah_pasien_sisa) / $data->jumlah_pasien_keluar), ' hari');
    }

    protected function bto($data)
    {
        if (!$data->jumlah_pasien_keluar || !$data->jumlah_tt) {
            return '';
        }

        return $this->format($data->jumlah_pasien_keluar / $data->jumlah_tt, ' kali');
    }

    protected function ndr($data)
    {
        if (!$data->jumlah_pasien_keluar) {
            return '';
        }

        return $this->format(($data->jumlah_pasien_keluar_meninggal_setelah_48 / $data->jumlah_pasien_keluar) * 1000, ' ‰');
    }

    protected function gdr($data)
    {
        if (!$data->jumlah_pasien_keluar) {
            return '';
        }

        return $this->format(($data->jumlah_pasien_keluar_meninggal / $data->jumlah_pasien_keluar) * 1000, ' ‰');
    }

    public function datatable($post)
    {
        $tanggalAwal  = $post['tanggalAwal'];
        $tanggalAkhir = $post['tanggalAkhir'];
        $ruangan      = $post['ruangan'];

        $dataPerRuangan   = $this->data($tanggalAwal, $tanggalAkhir, $ruangan, 'per-ruangan');
        $sensusPerRuangan = $this->sensus($dataPerRuangan, $tanggalAwal, $tanggalAkhir, 'per-ruangan');
        $rekapPerRuangan  = $this->rekap($dataPerRuangan, $sensusPerRuangan, $tanggalAwal, $tanggalAkhir, $ruangan, 'per-ruangan');

        if ($ruangan === 'semua') {
            $dataTotal   = $this->data($tanggalAwal, $tanggalAkhir, $ruangan, 'total');
            $sensusTotal = $this->sensus($dataTotal, $tanggalAwal, $tanggalAkhir, 'total');
            $rekapTotal  = $this->rekap($dataTotal, $sensusTotal, $tanggalAwal, $tanggalAkhir, $ruangan, 'total');
        }

        $data = array_merge($rekapPerRuangan, $rekapTotal ?? []);
        if ($ruangan !== 'semua') {
            $data = array_values(array_filter($data, fn($row) => $row->id_ruangan === $ruangan));
        }

        return [
            'countAll'      => count($data),
            'countFiltered' => count($data),
            'data'          => $data,
        ];
    }

    public function excel($downloadDate, $tanggalAwal, $tanggalAkhir, $ruangan, $mode)
    {
        $data   = $this->data($tanggalAwal, $tanggalAkhir, $ruangan, $mode);
        $sensus = $this->sensus($data, $tanggalAwal, $tanggalAkhir, $mode);
        $rekap  = $this->rekap($data, $sensus, $tanggalAwal, $tanggalAkhir, $ruangan, $mode);

        return (object) [
            'data'   => $this->dataRows($data, $mode),
            'sensus' => $this->sensusRows($sensus),
            'rekap'  => $this->rekapRows($rekap),
        ];
    }
}
