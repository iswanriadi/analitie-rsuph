<?php

namespace App\Controllers\PengolahanData;

use App\Controllers\BaseController;
use App\Models\PengolahanData\MappingRiGabungModel;
use DateTime;
use Exception;

class MappingRiGabung extends BaseController
{
    protected MappingRiGabungModel $model;

    public function __construct()
    {
        $this->model = new MappingRiGabungModel();
    }

    public function index()
    {
        return view('pengolahan_data/mapping_ri_gabung/index', [
            'ruangan'         => $this->referensiModel->ruangan(),
            'penjamin'        => $this->referensiModel->penjamin(),
            'statusKamarInap' => $this->referensiModel->statusKamarInap(),
        ]);
    }

    public function fetchDt()
    {
        $post = $this->request->getPost();

        if ($response = $this->validasiResponse($this->validasiService->tanggalMasuk($post, 40, true))) return $response;
        if ($response = $this->validasiResponse($this->validasiService->tanggalKeluar($post, 40, true))) return $response;
        if ($response = $this->validasiResponse($this->validasiService->ruangan($post, true))) return $response;
        if ($response = $this->validasiResponse($this->validasiService->penjamin($post, true))) return $response;
        if ($response = $this->validasiResponse($this->validasiService->statusKamarInap($post, true))) return $response;
        if ($response = $this->validasiResponse($this->validasiService->statusMappingRi($post, true))) return $response;
        if ($response = $this->validasiResponse($this->validasiService->statusRawatGabung($post, true))) return $response;

        return $this->dtResponse(200, null, $post, $this->model->datatable($post));
    }

    public function show($id, $statusGabung)
    {
        if (!request()->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $data = $this->model->show(hashids_decode($id), $statusGabung);
        if ($data) {
            return $this->response->setJSON([
                'data' => $data,
            ]);
        }
        return $this->response->setJSON([
            'message' => 'Data tidak ditemukan',
        ])->setStatusCode(400);
    }

    public function update($type)
    {
        if (!request()->isAJAX()) {
            return $this->response->setStatusCode(403);
        }

        $json                 = $this->request->getJSON(true);
        $data['noRawat']      = $json['row']['no_rawat'];
        $data['tanggalMasuk'] = $json['row']['tanggal_masuk'];
        $data['jamMasuk']     = $json['row']['jam_masuk'];
        if ($type == 'tanggal-masuk' || $type == 'jam-masuk' || $type == 'tanggal-keluar' || $type == 'jam-keluar') {
            $data['update']          = $json['data'];
        } else if ($type == 'mapping') {
            $data['idMapping']       = $json['row']['id_mapping'];
            $data['mappingNoRawat']  = $json['data']['mapping_no_rawat'];
            $data['mappingIsGabung'] = $json['data']['mapping_is_gabung'];
        }

        if ($type == 'tanggal-masuk') {
            service('validation')->setRules([
                'update' => [
                    'label' => 'Tanggal Masuk',
                    'rules' => 'required|valid_date[Y-m-d]',
                ],
            ]);
        } else if ($type == 'jam-masuk') {
            service('validation')->setRules([
                'update' => [
                    'label' => 'Jam Masuk',
                    'rules' => 'required|valid_date[H:i:s]',
                ],
            ]);
        } else if ($type == 'tanggal-keluar') {
            service('validation')->setRules([
                'update' => [
                    'label' => 'Tanggal Keluar',
                    'rules' => 'required|valid_date[Y-m-d]',
                ],
            ]);
        } else if ($type == 'jam-keluar') {
            service('validation')->setRules([
                'update' => [
                    'label' => 'Jam Keluar',
                    'rules' => 'required|valid_date[H:i:s]',
                ],
            ]);
        } else if ($type == 'mapping') {
            service('validation')->setRules([
                'mappingIsGabung' => [
                    'label' => 'Status Rawat Gabung',
                    'rules' => 'required|in_list[0,1]',
                ],
            ]);
        }
        if (!service('validation')->run($data)) {
            return $this->response->setJSON([
                'message' => 'Gagal menyimpan',
                'errors'  => service('validation')->getErrors(),
            ])->setStatusCode(400);
        }

        if ($type == 'tanggal-masuk' || $type == 'jam-masuk' || $type == 'tanggal-keluar' || $type == 'jam-keluar') {
            try {
                $result = $this->model->ubah($data, $type);

                if ($result === false) {
                    return $this->response->setJSON([
                        'message' => 'Gagal menyimpan',
                    ])->setStatusCode(500);
                }

                return $this->response->setJSON([
                    'message'  => 'Data berhasil disimpan',
                ]);
            } catch (Exception $e) {
                return $this->response->setJSON([
                    'message' => 'Gagal menyimpan',
                ])->setStatusCode(500);
            }
        } else if ($type == 'mapping') {
            try {
                $result = $this->model->tambahMapping($data);

                if ($result === false) {
                    return $this->response->setJSON([
                        'message' => 'Gagal menyimpan',
                    ])->setStatusCode(500);
                }

                return $this->response->setJSON([
                    'message'  => 'Data berhasil disimpan',
                ]);
            } catch (Exception $e) {
                return $this->response->setJSON([
                    'message' => 'Gagal menyimpan',
                ])->setStatusCode(500);
            }
        }
    }
}
