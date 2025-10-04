<?php
require_once '../db/config.php';

require '../vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_FILES['file_excel']) && $_FILES['file_excel']['name'] != '') {
    $fileName = $_FILES['file_excel']['tmp_name'];

    $spreadsheet = IOFactory::load($fileName);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    $success = 0;
    $failed = 0;

    foreach ($rows as $index => $row) {
        if ($index == 0) continue; 

        $nim = mysqli_real_escape_string($conn, $row[0]);
        $nama = mysqli_real_escape_string($conn, $row[1]);
        $no_hp = mysqli_real_escape_string($conn, $row[2]);
        $email = mysqli_real_escape_string($conn, $row[3]);
        $angkatan = mysqli_real_escape_string($conn, $row[4]);
        $password_mahasiswa= sha1($nim);
        $peran = "2";

        $cek = mysqli_query($conn, "SELECT * FROM tb_mahasiswa WHERE nim='$nim'");
        if (mysqli_num_rows($cek) > 0) {
            $failed++;
            continue;
        }

        $sql = mysqli_query($conn, "INSERT INTO tb_mahasiswa (nim, nama_mahasiswa, no_hp, email, angkatan)
                                    VALUES ('$nim','$nama','$no_hp','$email','$angkatan')");
        $query_pengguna = mysqli_query($conn, "INSERT INTO tb_pengguna (username, password, peran, nama) VALUES ('$nim', '$password_mahasiswa', '$peran', '$nama')");
        if ($sql) {
            $success++;
        } else {
            $failed++;
        }
    }

    echo "<script>
        alert('Import selesai. Berhasil: $success, Gagal: $failed');
        document.location.href='../data_mahasiswa_admin';
    </script>";
} else {
    echo "<script>
        alert('Tidak ada file yang di-upload');
        document.location.href='../data_mahasiswa';
    </script>";
}
?>
