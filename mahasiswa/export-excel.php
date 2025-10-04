<?php

require '../vendor/autoload.php';
require_once '../db/config.php';

$query_mahasiswa = mysqli_query($conn, "SELECT * FROM tb_mahasiswa")or die (mysqli_error($conn));
$rv = mysqli_num_rows($query_mahasiswa);
$no = 1;
$baris = 2;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$spreadsheet = new Spreadsheet();
$activeWorksheet = $spreadsheet->getActiveSheet();
$activeWorksheet->setTitle('Data_Mahasiswa');
$activeWorksheet->setCellValue('A1', 'No');
$activeWorksheet->setCellValue('B1', 'NIM');
$activeWorksheet->setCellValue('C1', 'NAMA MAHASISWA');
$activeWorksheet->setCellValue('D1', 'NO HP');
$activeWorksheet->setCellValue('E1', 'EMAIL');
$activeWorksheet->setCellValue('F1', 'ANGKATAN');
$activeWorksheet->getStyle('A1:F1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
$activeWorksheet->getStyle('A1:F1')->getFont()->setBold(true);
// $activeWorksheet->getStyle('A:F')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
// $lastRow = $activeWorksheet->getHighestRow();
// $activeWorksheet->getStyle('A1:F' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);



foreach(range('A','F') as $columnID){
    $activeWorksheet->getColumnDimension($columnID)->setAutoSize(true);
}

if($rv > 0){
    while($row = mysqli_fetch_assoc($query_mahasiswa)){
        $activeWorksheet->setCellValue('A'.$baris, $no++);
        $activeWorksheet->setCellValue('B'.$baris, $row['nim']);
        $activeWorksheet->setCellValue('C'.$baris, $row['nama_mahasiswa']);
        $activeWorksheet->setCellValue('D'.$baris, $row['no_hp']);
        $activeWorksheet->setCellValue('E'.$baris, $row['email']);
        $activeWorksheet->setCellValue('F'.$baris, $row['angkatan']);
        $baris++;
    }

}

$nama = 'data_mahasiswa'. date('d-m-Y H:i:s');
$filename = $nama.'.xlsx'; // nama file download

// Atur header biar auto download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

// Simpan langsung ke output (browser)
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;