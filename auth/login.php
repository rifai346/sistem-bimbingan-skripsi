<?php
require_once '../db/config.php';

      if (isset($_POST['login'])){
        $inputan_username= trim(mysqli_real_escape_string($conn, $_POST['username'])); //mengambil value dari elemen username
        $inputan_password= sha1(trim(mysqli_real_escape_string($conn, $_POST['password']))); //mengambil value dari elemen password lalu di encrypsi sha1
        
        $query_pengecekan= mysqli_query($conn,"select * from tb_pengguna where username ='$inputan_username' and password ='$inputan_password'")or die(mysqli_error($conn));
        $return_value = mysqli_num_rows($query_pengecekan);
        
        if($return_value > 0){

            $array=mysqli_fetch_assoc($query_pengecekan);
            $peran = $array['peran'];
            $id_user=$array['id_pengguna'];
            $nama_pengguna=$array['nama'];
            if($peran == "0"){
                session_start();
                $_SESSION['username']=$inputan_username;
                $_SESSION['peran']=$peran;
                $_SESSION['id_pengguna']=$id_user;
                $_SESSION['nama']=$nama_pengguna;
                echo"<script>window.location='../dashboard_admin'</script>";
            }elseif($peran == "1"){
                session_start();
                $_SESSION['username']=$inputan_username;
                $_SESSION['peran']=$peran;
                $_SESSION['id_pengguna']=$id_user;
                $_SESSION['nama']=$nama_pengguna;
                echo"<script>window.location='../dashboard_dosen'</script>";
            }elseif($peran == "2"){
                session_start();
                $_SESSION['username']=$inputan_username;
                $_SESSION['peran']=$peran;
                $_SESSION['id_pengguna']=$id_user;
                $_SESSION['nama']=$nama_pengguna;
                echo"<script>window.location='../dashboard_mahasiswa'</script>";
            }
        }else{
            echo "<script>alert('Username atau password salah!')</script>";
            echo "<script>window.location='../auth'</script>";
        }
      }
?>