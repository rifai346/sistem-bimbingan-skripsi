<?php
session_start();
require_once '../db/config.php';

$halaman = 'dashboard_admin';
if ($_SESSION['peran'] != '0') {
    session_destroy();
    header("location:../auth");
} else {


?>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>SISTEM BIMBINGAN TA - Dashboard Admin</title>
        <style>
            /* Efek hover biar elegan */
            .hover-card {
                transition: all 0.3s ease;
            }

            .hover-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
            }
        </style>
        <?php
        include '../style.php';
        ?>

    </head>

    <body>
        <?php
        $j_mahasiswa = mysqli_query($conn, "SELECT COUNT(*) AS jumlah_mahasiswa FROM tb_mahasiswa");
        $row_jumlah_mahasiswa = mysqli_fetch_assoc($j_mahasiswa);
        $mahasiswa = $row_jumlah_mahasiswa['jumlah_mahasiswa'];

        $j_dosen = mysqli_query($conn, "SELECT COUNT(*) AS jumlah_dosen FROM tb_dosen");
        $row_jumlah_dosen = mysqli_fetch_assoc($j_dosen);
        $dosen = $row_jumlah_dosen['jumlah_dosen'];

        $j_jurusan = mysqli_query($conn, "SELECT COUNT(*) AS jumlah_jurusan FROM tb_jurusan");
        $row_jumlah_jurusan = mysqli_fetch_assoc($j_jurusan);
        $jurusan = $row_jumlah_jurusan['jumlah_jurusan'];

        $j_angkatan = mysqli_query($conn, "SELECT COUNT(*) AS jumlah_angkatan FROM tb_angkatan");
        $row_jumlah_angkatan = mysqli_fetch_assoc($j_angkatan);
        $angkatan = $row_jumlah_angkatan['jumlah_angkatan'];

        ?>
        <div id="app">
            <?php
            include '../sidebar.php';
            ?>
            <?php include '../navbar.php'; ?>
            <div id="main" class="mt-6">
                <header class="mb-3">
                    <a href="#" class="burger-btn d-block d-xl-none">
                        <i class="bi bi-justify fs-3"></i>
                    </a>
                </header>

                <div class="page-heading">
                    <h1>Dashboard <?= $_SESSION['nama'] ?></h1>
                </div>
                <div class="page-content">
                    <section class="row">
                        <div class="col-12 col-lg-12">
                            <div class="row g-4">
                                <!-- Card Mahasiswa -->
                                <div class="col-6 col-lg-3 col-md-6">
                                    <a href="../mahasiswa/" class="text-decoration-none text-dark">
                                        <div class="card shadow-sm border-0 rounded-4 hover-card">
                                            <div class="card-body px-4 py-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="stats-icon bg-purple text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px; height:50px;">
                                                        <i class="iconly-boldShow fs-4"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="text-muted mb-1">Mahasiswa</h6>
                                                        <h5 class="fw-bold mb-0"><?= $mahasiswa ?></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <!-- Card Dosen -->
                                <div class="col-6 col-lg-3 col-md-6">
                                    <a href="../dosen/" class="text-decoration-none text-dark">
                                        <div class="card shadow-sm border-0 rounded-4 hover-card">
                                            <div class="card-body px-4 py-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="stats-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px; height:50px;">
                                                        <i class="iconly-boldProfile fs-4"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="text-muted mb-1">Dosen</h6>
                                                        <h5 class="fw-bold mb-0"><?= $dosen ?></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <!-- Card Jurusan -->
                                <div class="col-6 col-lg-3 col-md-6">
                                    <a href="../jurusan/" class="text-decoration-none text-dark">
                                        <div class="card shadow-sm border-0 rounded-4 hover-card">
                                            <div class="card-body px-4 py-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="stats-icon bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px; height:50px;">
                                                        <i class="iconly-boldAdd-User fs-4"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="text-muted mb-1">Jurusan</h6>
                                                        <h5 class="fw-bold mb-0"><?= $jurusan ?></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>

                                <!-- Card Angkatan -->
                                <div class="col-6 col-lg-3 col-md-6">
                                    <a href="../angkatan/" class="text-decoration-none text-dark">
                                        <div class="card shadow-sm border-0 rounded-4 hover-card">
                                            <div class="card-body px-4 py-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="stats-icon bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:50px; height:50px;">
                                                        <i class="iconly-boldBookmark fs-4"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="text-muted mb-1">Angkatan</h6>
                                                        <h5 class="fw-bold mb-0"><?= $angkatan ?></h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>



                <?php
                include '../footer.php';
                ?>
            </div>

        </div>
        <?php
        include '../script.php'
        ?>
    </body>

    </html>

<?php
}
?>