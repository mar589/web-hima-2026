<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Staffmud;
use Carbon\Carbon;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


class StaffmudExportController extends Controller
{
    public function export()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set header kolom
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Nama');
        $sheet->setCellValue('C1', 'NIM');
        $sheet->setCellValue('D1', 'Prodi');
        $sheet->setCellValue('E1', 'WhatsApp');
        $sheet->setCellValue('F1', 'Pilihan 1');
        $sheet->setCellValue('G1', 'Pilihan 2');
        $sheet->setCellValue('H1', 'Link');
        $sheet->setCellValue('I1', 'Tanggal Daftar');

        // Ambil data dari database
        $mahasiswa = Staffmud::all();
        $row = 2;

        foreach ($mahasiswa as $index => $data) {
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $data->nama);
            $sheet->setCellValue('C' . $row, $data->nim);
            $sheet->setCellValue('D' . $row, $data->prodi);
            $sheet->setCellValue('E' . $row, $data->whatsapp);
            $sheet->setCellValue('F' . $row, $data->pilsatu);
            $sheet->setCellValue('G' . $row, $data->pildua);
            $sheet->setCellValue('H' . $row, $data->link);
            $sheet->setCellValue('I' . $row, Carbon::parse($data->created_at)->format('d F Y, h:i A'));       
            $row++;
        }

        // Simpan sebagai file Excel
        $writer = new Xlsx($spreadsheet);
        $fileName = 'staffmud.xlsx';
        $filePath = storage_path('app/public/' . $fileName);
        $writer->save($filePath);

        return response()->download($filePath);
    }
}
