<?php
require_once "../db/config.php";
$id = $_GET['id'];
$query_hapus = mysqli_query($conn, "DELETE FROM tb_angkatan WHERE id_angkatan = '$id'") or die(mysqli_error($conn));
echo "<script>alert('Data Berhasil Dihapus');window.location='../data_angkatan_admin';</script>";
