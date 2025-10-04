<?php
if ($_SESSION['peran'] == 0) {
?>
    <div id="sidebar" class="active">
        <div class="sidebar-wrapper active">
            <div class="sidebar-header">
                <div class="d-flex justify-content-between">
                    <div class="logo">
                        <a href="index.html"><img src="../template/dist/assets/images/logo/logo.png" alt="Logo" srcset=""></a>
                    </div>
                    <div class="toggler">
                        <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                    </div>
                </div>
            </div>
            <div class="sidebar-menu">
                <ul class="menu">

                    <li class="sidebar-item <?php if ($halaman == 'dashboard_admin') {
                                                                                echo 'active';
                                                                            } ?>">
                        <a href="../dashboard_admin" class='sidebar-link'>
                            <i class="bi bi-house-fill"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    <li class="sidebar-item <?php if ($halaman == 'halaman_angkatan') {
                                                                                echo 'active';
                                                                            } ?>">
                        <a href="../angkatan" class='sidebar-link'>
                            <i class="bi bi-reception-4"></i>
                            <span>Data Angkatan</span>
                        </a>
                    </li>
                    <li class="sidebar-item <?php if ($halaman == 'halaman_mahasiswa') {
                                                                                echo 'active';
                                                                            } ?>">
                        <a href="../mahasiswa" class='sidebar-link'>
                            <i class="bi bi-person-bounding-box"></i>
                            <span>Mahasiswa</span>
                        </a>
                    </li>
                    <li class="sidebar-item <?php if ($halaman == 'halaman_dosen') {
                                                                                echo 'active';
                                                                            } ?>">
                        <a href="../dosen" class='sidebar-link'>
                            <i class="bi bi-person-lines-fill"></i>
                            <span>Dosen</span>
                        </a>
                    </li>
                    <li class="sidebar-item <?php if ($halaman == 'halaman_jurusan') {
                                                                                echo 'active';
                                                                            } ?>">
                        <a href="../jurusan" class='sidebar-link'>
                            <i class="bi bi-person-lines-fill"></i>
                            <span>Jurusan</span>
                        </a>
                    </li>
                    <li class="sidebar-item <?php if ($halaman == 'halaman_kelas_bimbingan') {
                                                                                echo 'active';
                                                                            } ?>">
                        <a href="../kelas_bimbingan" class='sidebar-link'>
                            <i class="bi bi-person-lines-fill"></i>
                            <span>Kelas Bimbingan</span>
                        </a>
                    </li>
                    <li class="sidebar-item ">
                        <a href="../ganti_password" class='sidebar-link'>
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Forget Password</span>
                        </a>
                    </li>
                    <li class="sidebar-item ">
                        <a href="../auth/logout.php" class='sidebar-link'>
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </a>
                    </li>



                </ul>
            </div>
            <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
        </div>
    </div>
<?php
} elseif ($_SESSION['peran'] == 1) {
?>
    <div id="sidebar" class="active">
        <div class="sidebar-wrapper ">
            <div class="sidebar-header">
                <div class="d-flex justify-content-between">
                    <div class="logo">
                        <a href="index.html"><img src="../template/dist/assets/images/logo/logo.png" alt="Logo" srcset=""></a>
                    </div>
                    <div class="toggler">
                        <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                    </div>
                </div>
            </div>
            <div class="sidebar-menu ">
                <ul class="menu">

                    <li class="sidebar-item <?php if ($halaman == 'dashboard_dosen') {
                                                                                echo 'active';
                                                                            } ?>">
                        <a href="../dashboard_dosen" class='sidebar-link active'>
                            <i class="bi bi-house-fill"></i>
                            <span>Home</span>
                        </a>
                    </li>

                    <li class="sidebar-item ">
                        <a href="../dosen" class='sidebar-link'>
                            <i class="bi bi-person-lines-fill"></i>
                            <span>Dosen</span>
                        </a>
                    </li>

                    <li class="sidebar-item <?php if ($halaman == 'kelas_bimbingan_dosen') {
                                                                                echo 'active';
                                                                            } ?>">
                        <a href="../kelas_bimbingan_dosen" class='sidebar-link'>
                            <i class="bi bi-person-lines-fill"></i>
                            <span>Kelas Bimbingan</span>
                        </a>
                    </li>
                    <li class="sidebar-item ">
                        <a href="../ganti_password" class='sidebar-link'>
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Forget Password</span>
                        </a>
                    </li>
                    <li class="sidebar-item ">
                        <a href="../auth/logout.php" class='sidebar-link'>
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </a>
                    </li>



                </ul>
            </div>
            <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
        </div>
    </div>
<?php
} elseif ($_SESSION['peran'] == 2) {
?>
    <div id="sidebar" class="active">
        <div class="sidebar-wrapper active">
            <div class="sidebar-header">
                <div class="d-flex justify-content-between">
                    <div class="logo">
                        <a href="index.html"><img src="../template/dist/assets/images/logo/logo.png" alt="Logo" srcset=""></a>
                    </div>
                    <div class="toggler">
                        <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                    </div>
                </div>
            </div>
            <div class="sidebar-menu">
                <ul class="menu">

                    <li class="sidebar-item <?php if ($halaman == 'dashboard_mahasiswa') {
                                                                                echo 'active';
                                                                            } ?>">
                        <a href="../dashboard_admin" class='sidebar-link'>
                            <i class="bi bi-house-fill"></i>
                            <span>Home</span>
                        </a>
                    </li>

                    <li class="sidebar-item ">
                        <a href="../mahasiswa" class='sidebar-link'>
                            <i class="bi bi-person-bounding-box"></i>
                            <span>Mahasiswa</span>
                        </a>
                    </li>


                    <li class="sidebar-item <?php if ($halaman == 'kelas_bimbingan_mahasiswa') {
                                                                                echo 'active';
                                                                            } ?>">
                        <a href="../kelas_bimbingan_mahasiswa" class='sidebar-link'>
                            <i class="bi bi-person-lines-fill"></i>
                            <span>Kelas Bimbingan</span>
                        </a>
                    </li>
                    <li class="sidebar-item ">
                        <a href="../ganti_password" class='sidebar-link'>
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Forget Password</span>
                        </a>
                    </li>
                    <li class="sidebar-item ">
                        <a href="../auth/logout.php" class='sidebar-link'>
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </a>
                    </li>



                </ul>
            </div>
            <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
        </div>
    </div>
<?php
} {
}
?>