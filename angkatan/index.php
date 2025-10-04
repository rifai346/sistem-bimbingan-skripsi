<?php
session_start();
require_once '../db/config.php';

$halaman = 'halaman_angkatan';
if ($_SESSION['peran'] != '0') {
    session_destroy();
    header("location:../auth");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahasiswa - Dashboard</title>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <?php include '../style.php'; ?>
</head>

<body>
    <div id="app">
        <?php include '../sidebar.php'; ?>
        <?php include '../navbar.php'; ?>
        <div id="main" class="mt-6">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <div class="page-heading">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3>Data Angkatan</h3>
                            <p class="text-muted">Daftar mahasiswa yang terdaftar</p>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Table</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Angkatan</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>

                <section class="section">
                    <div class="card">
                        <div class="card-header">
                            <h5>Table Angkatan</h5>
                        </div>
                        <div class="card-body">
                            <!-- Tombol Aksi -->
                            <button type="button" class="btn btn-primary block"
                                data-bs-toggle="modal" data-bs-target="#modal-tambah">
                                <i class="bi bi-file-plus"></i>
                                Tambah Mahasiswa
                            </button>
                            <button type="button" class="btn btn-success btn-md" data-bs-toggle="modal" data-bs-target="#modal-import">
                                <i class="bi bi-file-earmark-excel"></i> Import
                            </button>
                            <a href="export-pdf.php" target="_blank" class="btn btn-danger btn-md">
                                <i class="bi bi-file-earmark-pdf"></i> Export PDF
                            </a>
                            <a href="export_excel.php" target="_blank" class="btn btn-success btn-md">
                                <i class="bi bi-file-earmark-spreadsheet"></i> Export Excel
                            </a>
                            <button type="button" class="btn btn-warning btn-md" data-bs-toggle="modal" data-bs-target="#modal-reset">
                                <i class="bi bi-arrow-clockwise"></i> Reset Data
                            </button>

                            <hr>
                            <!-- Tabel Mahasiswa -->
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Angkatan</th>
                                        <th>AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query_angkatan = mysqli_query($conn, "SELECT * FROM tb_angkatan order by angkatan asc") or die(mysqli_error($conn));
                                    $no = 1;
                                    $rv = mysqli_num_rows($query_angkatan);
                                    if ($rv > 0) {
                                        while ($row = mysqli_fetch_array($query_angkatan)) {
                                    ?>
                                            <tr>
                                                <td><?php echo $no++; ?></td>
                                                <td><?php echo $row['angkatan']; ?></td>
                                                <td>

                                                    <a href="hapus.php?id=<?php echo $row['id_angkatan']; ?>"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Yakin ingin menghapus angkatan <?php echo $row['angkatan']; ?> ?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                    }
                                    ?>



                                    <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>

            <?php include '../footer.php'; ?>
        </div>
    </div>




    <?php include '../script.php'; ?>

    <script>
        document.addEventListener("click", function(e) {
            if (e.target.closest(".open-modal-button")) {
                const btn = e.target.closest(".open-modal-button");
                document.getElementById("nim2").value = btn.dataset.nim;
                document.getElementById("nim3").value = btn.dataset.nim;
                document.getElementById("nama2").value = btn.dataset.nama;
                document.getElementById("nohp2").value = btn.dataset.nohp;
                document.getElementById("email2").value = btn.dataset.email;
                document.getElementById("angkatan2").value = btn.dataset.angkatan;
            }
        });
    </script>
</body>

</html>