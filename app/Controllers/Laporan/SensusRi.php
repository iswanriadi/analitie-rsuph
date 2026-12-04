<?php

namespace App\Controllers\Laporan;

use App\Controllers\BaseController;
use App\Models\Laporan\SensusRiModel;
use DateTime;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SensusRi extends BaseController
{
    protected SensusRiModel $model;

    public function __construct()
    {
        $this->model = new SensusRiModel();
    }

    public function index()
    {
        return view('laporan/sensus_ri/index', [
            'ruangan' => $this->referensiModel->ruangan(),
        ]);
    }

    public function fetchDt()
    {
        ini_set('memory_limit', '2G');
        set_time_limit(0);

        $post = $this->request->getPost();

        if ($response = $this->validasiResponse($this->validasiService->tanggal($post, 40, true))) return $response;

        return $this->dtResponse(200, null, $post, $this->model->datatable($post));
    }

    public function excel()
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');

        $post         = $this->request->getPost();
        $tanggalAwal  = $post['tanggalAwal'];
        $tanggalAkhir = $post['tanggalAkhir'];
        $ruangan      = $post['ruangan'];
        $mode         = $post['mode'];

        if ($mode === 'total') {
            $ruangan = 'semua';
        };

        $downloadDate = new DateTime();
        $data         = $this->model->excel($downloadDate, $tanggalAwal, $tanggalAkhir, $ruangan, $mode);
        $jumlahTt     = $this->model->jumlahTt($ruangan);
        $spreadsheet  = IOFactory::load(WRITEPATH . 'templates/sensus-ri.xlsx');
        $filename     = 'Sensus Rawat Inap ' . $downloadDate->format('d/m/Y H:i:s') . '.xlsx';
        service('logService')->note('excel | ' . $filename . ' | ' . $tanggalAwal . ' ' . $tanggalAkhir);

        $spreadsheet->setActiveSheetIndex(0);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', $sheet->getCell('A1')->getValue() . ' - ' . ($mode === 'per-ruangan' ? 'PER RUANGAN' : ($mode === 'total' ? 'TOTAL' : '')));
        $sheet->setCellValue('A2', $sheet->getCell('A2')->getValue() . ' ' . $this->referensiModel->getNamaById($this->referensiModel->ruangan(), $ruangan));
        $sheet->setCellValue('A3', $sheet->getCell('A3')->getValue() . ' ' . (new DateTime($tanggalAwal))->format('d/m/Y') . ' s.d. ' . (new DateTime($tanggalAkhir))->format('d/m/Y'));
        $sheet->setCellValue('A4', $sheet->getCell('A4')->getValue() . ' ' . $jumlahTt);
        $sheet->setCellValue('A5', $sheet->getCell('A5')->getValue() . ' ' . $downloadDate->format('d/m/Y H:i:s'));
        $firstRow = 11;
        $lastRow  = $firstRow + count($data->data) - 1;
        $sheet->fromArray($data->data, '', "A{$firstRow}");
        $sheet->getStyle("H{$firstRow}:I{$lastRow}")->getNumberFormat()->setFormatCode('dd/mm/yyyy hh:mm:ss');
        $sheet->getStyle("A{$firstRow}:AF{$lastRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->setSelectedCell('A1');

        $spreadsheet->setActiveSheetIndex(1);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', $sheet->getCell('A1')->getValue() . ' - ' . ($mode === 'per-ruangan' ? 'PER RUANGAN' : ($mode === 'total' ? 'TOTAL' : '')));
        $sheet->setCellValue('A2', $sheet->getCell('A2')->getValue() . ' ' . $this->referensiModel->getNamaById($this->referensiModel->ruangan(), $ruangan));
        $sheet->setCellValue('A3', $sheet->getCell('A3')->getValue() . ' ' . (new DateTime($tanggalAwal))->format('d/m/Y') . ' s.d. ' . (new DateTime($tanggalAkhir))->format('d/m/Y'));
        $sheet->setCellValue('A4', $sheet->getCell('A4')->getValue() . ' ' . $jumlahTt);
        $sheet->setCellValue('A5', $sheet->getCell('A5')->getValue() . ' ' . $downloadDate->format('d/m/Y H:i:s'));
        $firstRow = 12;
        $lastRow  = $firstRow + count($data->sensus) - 1;
        $sheet->fromArray($data->sensus, '', "A{$firstRow}");
        $sheet->getStyle("A{$firstRow}:AD{$lastRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->setSelectedCell('A1');

        $spreadsheet->setActiveSheetIndex(2);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', $sheet->getCell('A1')->getValue() . ' - ' . ($mode === 'per-ruangan' ? 'PER RUANGAN' : ($mode === 'total' ? 'TOTAL' : '')));
        $sheet->setCellValue('A2', $sheet->getCell('A2')->getValue() . ' ' . $this->referensiModel->getNamaById($this->referensiModel->ruangan(), $ruangan));
        $sheet->setCellValue('A3', $sheet->getCell('A3')->getValue() . ' ' . (new DateTime($tanggalAwal))->format('d/m/Y') . ' s.d. ' . (new DateTime($tanggalAkhir))->format('d/m/Y'));
        $sheet->setCellValue('A4', $sheet->getCell('A4')->getValue() . ' ' . $jumlahTt);
        $sheet->setCellValue('A5', $sheet->getCell('A5')->getValue() . ' ' . $downloadDate->format('d/m/Y H:i:s'));
        $firstRow = 9;
        $lastRow  = $firstRow + count($data->rekap) - 1;
        $sheet->fromArray($data->rekap, '', "A{$firstRow}");
        $sheet->getStyle("A{$firstRow}:I{$lastRow}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        $sheet->setSelectedCell('A1');

        $spreadsheet->setActiveSheetIndex(0);
        ob_start();
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        $excelOutput = ob_get_clean();
        return $this->response
            ->setHeader('X-CSRF', csrf_hash())
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($excelOutput);
    }
}
