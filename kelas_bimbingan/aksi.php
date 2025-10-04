<?php
require_once "../db/config.php";

if (isset($_POST['tambah'])) {
    $judul = $_POST['judul'];
    $dosen1 = $_POST['dosen_1'];
    $dosen2 = $_POST['dosen_2'];
    $mhs = $_POST['mhs'];
    $status = 0;

    $query = mysqli_query($conn, "INSERT INTO tb_kelas_bimbingan (judul, status) VALUES ('$judul', '$status')") or die(mysqli_error($conn));    
    if ($query) {
        $id = mysqli_insert_id($conn);
        echo $id;
        $query1 = mysqli_query($conn, "INSERT INTO tb_dosen_pembimbing (id_kelas_bimbingan, nidn, nim, level) VALUES ('$id', '$dosen1', '$mhs', '1')") or die(mysqli_error($conn));
        $query2 = mysqli_query($conn, "INSERT INTO tb_dosen_pembimbing VALUES (NULL,'$id', '$dosen2', '$mhs', '2')") or die(mysqli_error($conn));
    }
    echo "<script>alert('Data Berhasil Disimpan');window.location='../kelas_bimbingan';</script>";
}
?>