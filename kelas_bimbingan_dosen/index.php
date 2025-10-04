<?php
session_start();
require_once '../db/config.php';

$halaman = 'kelas_bimbingan_dosen';
if ($_SESSION['peran'] != '1') {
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
        <div id="main">
            <header class="mb-3" class="mt-6">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <div class="page-heading">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3>Kelas Bimbingan Dosen</h3>
                            <p class="text-muted">Kelas Bimbingan Dosen</p>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="../dashboard_dosen/">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Dosen</li>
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
                            <button type="button" class="btn btn-info btn-md" data-bs-toggle="modal" data-bs-target="#modal-tambah">
                                <i class="fas fa-plus"></i>
                                Tambah Data
                            </button>

                            <a href="export.php" class="btn btn-warning btn-md" target="_blank">
                                <i class="fas fa-file-export"></i>
                                Export PDF
                            </a>

                            <a href="excel.php" class="btn btn-warning btn-md" target="_blank">
                                <i class="fas fa-file-excel"></i>
                                Export EXCEL
                            </a>

                            <hr>
                            <!-- Tabel Mahasiswa -->
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Judul</th>
                                        <th>Dosen Pembimbing</th>
                                        <th>Mahasiswa</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $nidn = $_SESSION['username'];
                                    $query = mysqli_query($conn, "SELECT kb.*,dp.nidn FROM tb_kelas_bimbingan kb INNER JOIN tb_dosen_pembimbing dp ON kb.id=dp.id_kelas_bimbingan WHERE dp.nidn='$nidn'") or die(mysqli_error($conn));
                                    $rv = mysqli_num_rows($query);
                                    $no_urut = 1;
                                    if ($rv > 0) {
                                        while ($row = mysqli_fetch_array($query)) {
                                            $id = $row['id'];
                                            $query_dosen_pembimbing = mysqli_query($conn, "SELECT dp.*, d.nidn, d.nama, d.gelar FROM tb_dosen_pembimbing dp  JOIN tb_dosen d ON dp.nidn = d.nidn WHERE dp.id_kelas_bimbingan = '$id' ") or die(mysqli_error($conn));
                                            $query_mahasiswa = mysqli_query($conn, "SELECT MIN(dp.id) AS id_dosen_pembimbing, m.nim, m.nama_mahasiswa FROM tb_dosen_pembimbing dp  JOIN tb_mahasiswa m ON dp.nim = m.nim WHERE dp.id_kelas_bimbingan = '$id' GROUP BY dp.nim ") or die(mysqli_error($conn));
                                    ?>
                                            <tr>
                                                <td><?php echo $no_urut++; ?></td>
                                                <td><?php echo $row['judul']; ?></td>
                                                <td>
                                                    <?php
                                                    while ($row_dosen_pembimbing = mysqli_fetch_array($query_dosen_pembimbing)) {
                                                        echo $row_dosen_pembimbing['nidn'] . " - " . $row_dosen_pembimbing['nama'] . " " . $row_dosen_pembimbing['gelar'] . "<br>";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    while ($row_mahasiswa = mysqli_fetch_array($query_mahasiswa)) {
                                                        echo $row_mahasiswa['nim'] . " - " . $row_mahasiswa['nama_mahasiswa'];
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php
                                                    $status =  $row['status'];
                                                    switch ($status) {
                                                        case "0":
                                                            echo "Judul";
                                                            break;
                                                        case "1":
                                                            echo "BAB I";
                                                            break;
                                                        case "2":
                                                            echo "BAB II";
                                                            break;
                                                        case "3":
                                                            echo "BAB III";
                                                            break;
                                                        case "4":
                                                            echo "BAB IV";
                                                            break;
                                                        case "5":
                                                            echo "BAB V";
                                                            break;
                                                        default:
                                                            echo "Belum Mendaftar";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                                                        <i class="fas fa-eye"> Detail</i>
                                                    </a>


                                                    <div class="modal fade" id="modal-hapus-<?php echo $row['nidn']; ?>">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h4 class="modal-title"> Hapus Data Dosen</h4>
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p>Apakah anda yakin ingin menghapus data dosen <b><?php echo $row['nama']; ?></b></p>
                                                                    <form action="aksi.php" method="post">
                                                                        <div class="card-body">
                                                                            <input type="hidden" class="form-control" id="nidn" name="nidn" maxlength="10" value="<?php echo $row['nidn']; ?>">
                                                                            <div class="modal-footer justify-content-between">
                                                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                                                <button type="submit" name="hapus" class="btn btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                                                                            </div>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                                <!-- /.modal-content -->
                                                            </div>
                                                            <!-- /.modal-dialog -->
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>


                                    <?php
                                        }
                                    } else {
                                        echo "<tr><td colspan='7' class = 'text-center'>Tidak ada data</td></tr>";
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




    <div class="modal fade" id="modal-tambah">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title"><i class="fas fa-plus"></i> Tambah Data Kelas Bimbingan</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Form Tambah -->
                    <form action="aksi.php" method="post">
                        <div class="card-body">
                            <div class="form-group">
                                <label>Dosen</label>
                                <select id="dosen" name="dosen" class="form-control select2bs4" style="width: 100%;">
                                    <option value="" disabled selected>-- Pilih Dosen --</option>
                                    <?php
                                    $query_dosen = mysqli_query($conn, "SELECT nidn, nama, gelar FROM tb_dosen ORDER BY nama DESC") or die(mysqli_error($conn));
                                    $rv = mysqli_num_rows($query_dosen);
                                    if ($rv > 0) {
                                        while ($row = mysqli_fetch_array($query_dosen)) {
                                    ?>
                                            <option value="<?= $row['nidn']; ?>"><?= $row['nidn'] . " - " . $row['nama'] . " " . $row['gelar']; ?></option>
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <option value="">- Tidak ada data dosen -</option>
                                    <?php

                                    }
                                    ?>

                                </select>
                            </div>

                            <div class="form-group">
                                <label>Mahasiswa</label>
                                <select id="mhs" name="mhs" class="form-control select2bs4" style="width: 100%;">
                                    <option value="" disabled selected>-- Pilih Mahasiswa --</option>
                                    <?php
                                    $query_mhs = mysqli_query($conn, "SELECT nim, nama_mahasiswa FROM tb_mahasiswa ORDER BY nama_mahasiswa DESC") or die(mysqli_error($conn));
                                    $rv = mysqli_num_rows($query_mhs);
                                    if ($rv > 0) {
                                        while ($row = mysqli_fetch_array($query_mhs)) {
                                    ?>
                                            <option value="<?= $row['nim']; ?>"><?= $row['nim'] . " - " . $row['nama_mahasiswa']; ?></option>
                                        <?php
                                        }
                                    } else {
                                        ?>
                                        <option value="">- Tidak ada data mahasiswa -</option>
                                    <?php

                                    }
                                    ?>

                                </select>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="submit" name="tambah" class="btn btn-primary btn-block"><i class="fas fa-save"></i> Simpan</button>
                        </div>
                </div>
                </form>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="modal-edit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="aksi.php" method="POST" class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="bi bi-pencil-square"></i> Edit Data Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>NIM</label>
                        <input type="text" class="form-control" id="nim2" disabled>
                        <input type="hidden" name="nim" id="nim3">
                    </div>
                    <div class="mb-3">
                        <label>Nama Mahasiswa</label>
                        <input type="text" class="form-control" id="nama2" name="nama_mahasiswa" required>
                    </div>
                    <div class="mb-3">
                        <label>No HP</label>
                        <input type="text" class="form-control" id="nohp2" name="no_hp" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" id="email2" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label>Angkatan</label>
                        <select class="form-select" id="angkatan2" name="angkatan" required>
                            <option value="">-- Pilih Angkatan --</option>
                            <?php
                            $query_angkatan = mysqli_query($conn, "SELECT * FROM tb_angkatan ORDER BY angkatan ASC");
                            while ($row2 = mysqli_fetch_array($query_angkatan)) {
                                echo '<option value="' . $row2['angkatan'] . '">' . $row2['angkatan'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="edit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Import -->
    <div class="modal fade" id="modal-import" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="import.php" method="POST" enctype="multipart/form-data" class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-file-earmark-excel"></i> Import Data Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="file" name="file_excel" class="form-control" required>
                    <small class="text-muted">Format: .xlsx / .xls / .csv</small>
                </div>
                <div class="modal-footer">
                    <a href="download_file_import.php" class="btn btn-light"><i class="bi bi-file-earmark"></i> Template</a>
                    <button type="submit" class="btn btn-success"><i class="bi bi-upload"></i> Upload</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Reset -->
    <div class="modal fade" id="modal-reset" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="reset.php" method="POST" class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="bi bi-arrow-clockwise"></i> Reset Data Mahasiswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-danger fw-bold">⚠ Data yang sudah direset tidak bisa dikembalikan!</p>
                    <input type="password" name="password" placeholder="Ketik password untuk konfirmasi" class="form-control" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="reset" class="btn btn-warning"><i class="bi bi-arrow-clockwise"></i> Reset</button>
                </div>
            </form>
        </div>
    </div>



    <?php include '../script.php'; ?>

    <!-- <script>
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
    </script> -->

    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>

    <script type="text/javascript">
        $(document).on('click', '.button_foto', function() {
            var button = $(this); // tombol yang dipencet
            var foto = button.data('img');
            var nim = button.data('nim');

            console.log("foto:", foto);
            console.log("nim:", nim);

            $('#modal-foto').find("input[name='nim']").val(nim);
            $('#modal-foto').find("#preview-foto").attr("src", foto);
        });
    </script>

</body>

</html>_