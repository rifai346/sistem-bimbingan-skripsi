<?php
session_start();
require_once '../db/config.php';

$halaman = 'halaman_jurusan';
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
                            <h3>Data Mahasiswa</h3>
                            <p class="text-muted">Daftar mahasiswa yang terdaftar</p>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Mahasiswa</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>

                <section class="section">
                    <div class="card">
                        <div class="card-header">
                            <h5>Table Mahasiswa</h5>
                        </div>
                        <div class="card-body">
                            <!-- Tombol Aksi -->
                            <button type="button" class="btn btn-primary block"
                                data-bs-toggle="modal" data-bs-target="#modal-tambah">
                                <i class="bi bi-file-plus"></i>
                                Tambah Data
                            </button>
                           

                            <hr>
                            <!-- Tabel Mahasiswa -->
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Jurusan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    $query = mysqli_query($conn, "SELECT * FROM tb_jurusan ORDER BY jurusan ASC") or die(mysqli_error($conn));
                                    $rv = mysqli_num_rows($query);
                                    $no_urut = 1;

                                    if ($rv > 0) {
                                        while ($row = mysqli_fetch_array($query)) {
                                    ?>
                                            <tr>
                                                <td><?php echo $no_urut++; ?></td>
                                                <td><?php echo $row['jurusan']; ?></td>
                                                <td>

                                                    <a href="?page=angkatan&hapus=<?php echo $row['kode_jurusan']; ?>"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Yakin ingin menghapus jurusan <?php echo $row['jurusan']; ?> ?')">
                                                        <i class="bi bi-trash"></i>
                                                    </a>

                                                </td>
                                            </tr>

                                            <?php
                                            if (isset($_GET['hapus'])) {
                                                $id = $_GET['hapus'];
                                                $query_hapus = mysqli_query($conn, "DELETE FROM tb_jurusan WHERE kode_jurusan = '$id'") or die(mysqli_error($conn));
                                                echo "<script>alert('Data Berhasil Dihapus');window.location='index.php';</script>";
                                            }
                                            ?>

                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='7'>Tidak ada data</td></tr>";
                                    }
                                    ?>

                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>

            <?php include '../footer.php'; ?>
        </div>
    </div>

   <!-- Modal Tambah -->
    <div class="modal fade text-left" id="modal-tambah" tabindex="-1" role="dialog" aria-labelledby="tambahMahasiswa" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <form action="aksi.php" method="POST" class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title white" id="tambahMahasiswa">
                        <i class="bi bi-plus-circle"></i> Tambah Data Jurusan
                    </h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i data-feather="x">X</i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Kode Jurusan</label>
                        <input type="text" class="form-control" name="nim" maxlength="10" required>
                    </div>
                    <div class="mb-3">
                        <label>Jurusan</label>
                        <input type="text" class="form-control" name="nama_mahasiswa" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                        <i class="bx bx-x d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">Batal</span>
                    </button>
                    <button type="submit" name="tambah" class="btn btn-primary ml-1">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>


    <?php include '../script.php'; ?>

   
</body>

</html>