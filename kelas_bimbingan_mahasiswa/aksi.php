<?php
require_once '../db/config.php';

if (isset($_POST['btn_pesan'])) {
    $id_kelas = $_POST['id_kelas_bimbingan'];
    $id_dospem = $_POST['id_dospem'];
    $nim = $_POST['nim'];
    $pesan = $_POST['pesan'];
    $waktu = date('Y-m-d H:i:s');

    $query_kelas = mysqli_query($conn, "SELECT status FROM tb_kelas_bimbingan WHERE id = '$id_kelas'") or die(mysqli_error($conn));

    $row_kelas = mysqli_fetch_array($query_kelas);

    $status = $row_kelas['status'];
    $query_pesan = mysqli_query($conn, "INSERT INTO tb_detail_bimbingan (id_kelas_bimbingan,id_dospem, nim, pesan, waktu, status) VALUES ('$id_kelas','$id_dospem', '$nim', '$pesan', '$waktu', '$status')") or die(mysqli_error($conn));

    echo "<script>window.location = '../kelas_bimbingan_mahasiswa/detail.php?id=" . $id_kelas . "';</script>";
}

if (isset($_POST['simpan_file'])) {
    $id_kelas = $_POST['id_kelas'];
    $id_dospem = $_POST['id_dospem'];
    $nim = $_POST['nim'];
    $waktu = date('Y-m-d H:i:s');
    $file_pesan = $_FILES['file']['name'];
    $tmp_name = $_FILES['file']['tmp_name'];
    $nama_file = round(date('YmdHis')) . '-' . $file_pesan;
    $path = "../template/file/" . $nama_file;

    $query_kelas = mysqli_query($conn, "SELECT status FROM tb_kelas_bimbingan WHERE id = '$id_kelas'") or die(mysqli_error($conn));

    if ($query_kelas) {
        $row_kelas = mysqli_fetch_array($query_kelas);
        $status = $row_kelas['status'];

        if (move_uploaded_file($tmp_name, $path)) {
            $query_pesan = mysqli_query($conn, "INSERT INTO tb_detail_bimbingan (id_kelas_bimbingan,id_dospem, nim, file, waktu, status) VALUES ('$id_kelas','$id_dospem', '$nim', '$path', '$waktu', '$status')") or die(mysqli_error($conn));
        }
    }

    echo "<script>window.location = '../kelas_bimbingan_mahasiswa/detail.php?id=" . $id_kelas . "';</script>";
}

if (isset($_GET['id_kelas_bimbingan'])) {
    $id_kelas = $_GET['id_kelas_bimbingan'];
    $query_kelas = mysqli_query($conn,"SELECT status FROM tb_kelas_bimbingan WHERE id = '$id_kelas'")or die(mysqli_error($conn));
    $row_kelas = mysqli_fetch_array($query_kelas);
    $status = $row_kelas['status'];
    $status++;
    $query_update = mysqli_query($conn,"UPDATE tb_kelas_bimbingan SET status = '$status' WHERE id = '$id_kelas'")or die(mysqli_error($conn));
    echo "<script>window.location = '../kelas_bimbingan_mahasiswa/detail.php?id=" . $id_kelas . "';</script>";
}