<?php
session_start();
require_once '../db/config.php';
require __DIR__ . '/../vendor/autoload.php';

class PDF extends FPDF
{
    function Header()
    {
        $this->Image('../template/img/PNC.png',15,10,25);

        $this->SetFont('Arial','B',11);
        $this->Cell(0,5,'KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI',0,1,'C');
        $this->SetFont('Arial','B',13);
        $this->Cell(0,7,'POLITEKNIK NEGERI CILACAP',0,1,'C');

        $this->SetFont('Arial','',10);
        $this->Cell(0,5,'Jalan Dr. Soetomo No. 1 Sidakaya - CILACAP 53212 Jawa Tengah',0,1,'C');
        $this->Cell(0,5,'Telepon: (0282) 533329, Fax: (0282) 537992',0,1,'C');
        $this->Cell(0,5,'www.pnc.ac.id Email: sekretariat@pnc.ac.id',0,1,'C');

        $this->Ln(2);
        $this->Line(10, 40, 200, 40);
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->SetTextColor(128);
        $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
    }

    function TableHeader()
    {
        $this->SetFont('Arial','B',11);
        $this->Cell(10,10,'No',1,0,'C');
        $this->Cell(25,10,'NIM',1,0,'C');
        $this->Cell(60,10,'Nama Mahasiswa',1,0,'C');
        $this->Cell(30,10,'No. HP',1,0,'C');
        $this->Cell(55,10,'Email',1,1,'C');
    }

    function TableBody($conn)
    {
        $this->SetFont('Arial','',10);
        $no = 1;
        $query = mysqli_query($conn,"SELECT * FROM tb_mahasiswa ORDER BY angkatan ASC");
        while($row = mysqli_fetch_assoc($query)){
            $this->Cell(10,8,$no++,1,0,'C');
            $this->Cell(25,8,$row['nim'],1,0);
            $this->Cell(60,8,$row['nama_mahasiswa'],1,0);
            $this->Cell(30,8,$row['no_hp'],1,0);
            $this->Cell(55,8,$row['email'],1,1);
        }
    }
}


$title = 'Laporan Data Mahasiswa';
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->SetTitle($title);
$pdf->SetAuthor('Sistem Presensi');

$pdf->AddPage();

$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,10,$title,0,1,'C');
$pdf->Ln(5);

$pdf->TableHeader();
$pdf->TableBody($conn);

$pdf->Output('D','data_mahasiswa.pdf');
