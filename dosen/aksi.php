<?php
require_once '../db/config.php';


if (isset($_POST['simpan'])) {
    $nidn   = mysqli_real_escape_string($conn, $_POST['nidn']);
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $gelar  = mysqli_real_escape_string($conn, $_POST['gelar']);
    $no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $peran = "1";
    $password_dosen = sha1($nidn);

    $query_cek_dosen = mysqli_query($conn, "SELECT * FROM tb_dosen WHERE nidn='$nidn'") or die (mysqli_error($conn));
    $return_value = mysqli_num_rows($query_cek_dosen);

    if ($return_value > 0 ) {
       echo "<script>alert('NIDN sudah terdaftar'); window.location.href='../data_dosen_admin';</script>";
} else {
    $query = mysqli_query($conn, "INSERT INTO tb_dosen (nidn, nama, gelar,no_hp, email) VALUES ('$nidn', '$nama','$gelar', '$no_hp', '$email')");
     $query_dosen = mysqli_query($conn, "INSERT INTO tb_pengguna (username,password,peran,nama) values ('$nidn','$password_dosen','$peran','$nama')") or die(mysqli_error($conn));
    echo "<script>alert('Data Mahasiswa Berhasil Disimpan'); window.location.href='../dosen';</script>";
}
}

if (isset($_POST['edit'])) {
    $nidn   = $_POST['nidn'];
    $nama   = $_POST['nama'];
    $gelar  = $_POST['gelar'];
    $no_hp  = $_POST['no_hp'];
    $email  = $_POST['email'];

    $sql = mysqli_query($conn, "UPDATE tb_dosen 
                                SET nama='$nama', gelar='$gelar', no_hp='$no_hp', email='$email' 
                                WHERE nidn='$nidn'")
        or die(mysqli_error($conn));
    if ($sql) {

        $query_edit_pengguna = mysqli_query($conn, "UPDATE tb_pengguna SET nama='$nama' WHERE username='$nidn'") or die(mysqli_error($conn));
        echo "<script>
            alert('Data berhasil diubah');
            document.location.href='../dosen';
        </script>";
    } else {
        echo "<script>
            alert('Data gagal diubah');
            document.location.href='../dosen';
        </script>";
    }
}

if (isset($_POST['hapus'])) {
    $nidn = $_POST['nidn'];
    $query_hapus = mysqli_query($conn, "DELETE FROM tb_dosen WHERE nidn = '$nidn'") or die(mysqli_error($conn));

    $query_hapus_pengguna = mysqli_query($conn, "DELETE FROM tb_pengguna WHERE username = '$nidn'") or die(mysqli_error($conn));
    echo "<script>
        alert('Data Berhasil Dihapus');
        window.location.href='../dosen';
    </script>";
}

if (isset($_POST['simpan_foto'])) {
    $nidn = $_POST['nidn'];
    $nama = $_FILES['foto']['name'];
    $extension = explode('.', $nama);
    $foto = 'foto-'.$nim.end($extension);
    $tmp_file = $_FILES['foto']['tmp_name'];
    $lokasi_file = '../template/img/'.$foto;
    move_uploaded_file($tmp_file, $lokasi_file);

    $query_update = mysqli_query($conn, "UPDATE tb_dosen SET foto = '$lokasi_file' WHERE nidn = '$nidn'") or die(mysqli_error($conn));
    echo "<script>alert('Foto Berhasil Diperbarui');window.location='../dosen';</script>";
}

?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11">
Swal.fire({
  icon: "error",
  title: "Oops...",
  text: "Something went wrong!",
  footer: '<a href="#">Why do I have this issue?</a>'
});

</script>