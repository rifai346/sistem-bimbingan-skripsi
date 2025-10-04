<?php
require_once "../db/config.php";

if (isset($_POST['tambah'])) {

    $nim = $_POST['nim'];
    $nama = $_POST['nama_mahasiswa'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $angkatan = $_POST['angkatan'];
    $kode_jurusan = $_POST['jurusan'];
    $peran = "2";
    $password_mahasiswa = sha1($nim);

    $query_reset = mysqli_query($conn, "SELECT * FROM tb_mahasiswa WHERE nim='$nim'") or die(mysqli_error($conn));
    $return_value = mysqli_num_rows($query_reset);

    if ($return_value > 0) {
        echo "<script>alert('NIM sudah terdaftar'); window.location.href='tambah.php';</script>";
    } else {
        $query = mysqli_query($conn, "INSERT INTO tb_mahasiswa (nim, nama_mahasiswa, no_hp, email, angkatan, kode_jurusan) VALUES ('$nim', '$nama', '$no_hp', '$email', '$angkatan', '$kode_jurusan')");
        $query_pengguna = mysqli_query($conn, "INSERT INTO tb_pengguna (username, password, peran, nama) VALUES ('$nim', '$password_mahasiswa', '$peran', '$nama')");
        echo "<script>alert('Data Mahasiswa Berhasil Disimpan'); window.location.href='../mahasiswa';</script>";
    }
}

if (isset($_POST['edit'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama_mahasiswa'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $angkatan = $_POST['angkatan'];


    $query = mysqli_query($conn, "UPDATE tb_mahasiswa SET nama_mahasiswa='$nama', no_hp='$no_hp', email='$email', angkatan='$angkatan' WHERE nim='$nim'") or die(mysqli_error($conn));

    $query_pengguna = mysqli_query($conn, "UPDATE tb_pengguna SET nama='$nama' WHERE username='$nim'") or die(mysqli_error($conn));
    echo "<script>alert('Data Mahasiswa Berhasil Diupdate'); window.location.href='../mahasiswa';</script>";
}

if (isset($_GET['nim'])) {
    $nim = $_GET['nim'];
    
    $query_hapus = mysqli_query($conn, "DELETE FROM tb_mahasiswa WHERE nim = '$nim'") or die(mysqli_error($conn));

    $query_hapus_pengguna = mysqli_query($conn,"DELETE FROM tb_pengguna WHERE username = '$nim'")or die(mysqli_error($conn));

    echo "<script>
        alert('Data Berhasil Dihapus');
        window.location.href='../mahasiswa';
    </script>";
}

if (isset($_POST['simpan_foto'])) {
    $nim = $_POST['nim'];
    $nama = $_FILES['foto']['name'];
    $extension = explode('.', $nama);
    $foto = 'foto-'.$nim.end($extension);
    $tmp_file = $_FILES['foto']['tmp_name'];
    $lokasi_file = '../template/img/'.$foto;
    move_uploaded_file($tmp_file, $lokasi_file);

    $query_update = mysqli_query($conn, "UPDATE tb_mahasiswa SET foto = '$lokasi_file' WHERE nim = '$nim'") or die(mysqli_error($conn));
    echo "<script>alert('Foto Berhasil Diperbarui');window.location='../mahasiswa';</script>";
}
?>
