<?php
session_start();
require_once '../db/config.php';

$halaman = 'halaman_mahasiswa';
if ($_SESSION['peran'] != '0') {
    session_destroy();
    header("location:../auth");
    exit;
}else{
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
        
        <div id="main" class="mt-6">
            <?php include '../navbar.php'; ?>
            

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
                                Tambah Mahasiswa
                            </button>
                            <button type="button" class="btn btn-success btn-md" data-bs-toggle="modal" data-bs-target="#modal-import">
                                <i class="bi bi-file-earmark-excel"></i> Import
                            </button>
                            <a href="export-pdf.php" target="_blank" class="btn btn-danger btn-md">
                                <i class="bi bi-file-earmark-pdf"></i> Export PDF
                            </a>
                            <a href="export-excel.php" target="_blank" class="btn btn-success btn-md">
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
                                        <th>Mahasiswa</th>
                                        <th>No. HP</th>
                                        <th>Email</th>
                                        <th>Angkatan</th>
                                        <th>Jurusan</th>
                                        <th>Foto</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query_mahasiswa = mysqli_query($conn, "SELECT m.nim, m.nama_mahasiswa, m.no_hp, m.email, m.foto, ak.id_angkatan, ak.angkatan, j.jurusan, j.kode_jurusan FROM tb_mahasiswa m 
                                                INNER JOIN tb_angkatan ak ON m.angkatan = ak.id_angkatan
                                                INNER JOIN tb_jurusan j ON m.kode_jurusan = j.kode_jurusan") or die(mysqli_error($conn));
                                    $query_jurusan = mysqli_query($conn, "SELECT * FROM tb_jurusan") or die(mysqli_error($conn));
                                    $row_jurusan = mysqli_fetch_array($query_jurusan);
                                    $no = 1;
                                    while ($row = mysqli_fetch_array($query_mahasiswa)) {
                                    ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $row['nim'] . " - " . $row['nama_mahasiswa']; ?></td>
                                            <td><?= $row['no_hp']; ?></td>
                                            <td><?= $row['email']; ?></td>
                                            <td><?= $row['angkatan']; ?></td>
                                            <td><?= $row_jurusan['kode_jurusan'] . " - " . $row['jurusan']; ?></td>
                                            <td>
                                                <?php
                                                $foto = $row['foto'];
                                                if ($foto == null) {
                                                    echo "<button id='button_foto' type='button' class='btn btn-outline-light btn-sm button_foto' data-bs-toggle='modal' data-bs-target='#modal-foto' 
                                                                    data-img='../template/img/pnc.png' 
                                                                    data-nim='" . $row['nim'] . "'>  
                                                                        <img src='../template/img/pnc.png' width='50px' height='50px'>
                                                                    </button>";
                                                } else {
                                                    echo "<button id='button_foto' type='button' class='btn btn-outline-light btn-sm button_foto' data-bs-toggle='modal' data-bs-target='#modal-foto' 
                                                                    data-img='" . $row['foto'] . "' 
                                                                    data-nim='" . $row['nim'] . "'>  
                                                                        <img src='" . $row['foto'] . "' width='50px' height='50px'>
                                                                    </button>";
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <!-- Tombol Edit -->
                                                <button type="button" class="btn btn-warning btn-sm open-modal-button"
                                                    data-bs-toggle="modal" data-bs-target="#modal-edit"
                                                    data-nim="<?= $row['nim']; ?>"
                                                    data-nama="<?= $row['nama_mahasiswa']; ?>"
                                                    data-nohp="<?= $row['no_hp']; ?>"
                                                    data-email="<?= $row['email']; ?>"
                                                    data-angkatan="<?= $row['angkatan']; ?>">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </button>

                                                <!-- Tombol Hapus -->
                                                <a href="aksi.php?nim=<?= $row['nim']; ?>" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>

            <?php include '../footer.php'; ?>
        </div>
    </div>

    <!-- Modal foto -->
    <div class="modal fade" id="modal-foto">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #ff0000;">
                    <h4 class="modal-title">
                        <i class="fas fa-undo" style="color: white;"></i>
                        <font color="white">
                            Edit Foto Mahasiswa
                        </font>
                    </h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: white;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="aksi.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <center>
                            <img id="preview-foto" src="" alt="foto" class="img-fluid" width="200">
                        </center>

                        <input type="hidden" name="nim" class="form-control" id="nim" hidden>
                        <div class="form-group">
                            <label for="exampleInputFile">File input</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="foto" class="custom-file-input" id="exampleInputFile">
                                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                </div>
                                <div class="input-group-append">
                                    <span class="input-group-text">Upload</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="simpan_foto" class="btn btn-danger btn-md btn-block">
                            <i class="fas fa-save"> Simpan</i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade text-left" id="modal-tambah" tabindex="-1" role="dialog" aria-labelledby="tambahMahasiswa" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
            <form action="aksi.php" method="POST" class="modal-content">
                <div class="modal-header bg-primary">
                    <h5 class="modal-title white" id="tambahMahasiswa">
                        <i class="bi bi-plus-circle"></i> Tambah Data Mahasiswa
                    </h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <i data-feather="x">X</i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>NIM</label>
                        <input type="text" class="form-control" name="nim" maxlength="10" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Mahasiswa</label>
                        <input type="text" class="form-control" name="nama_mahasiswa" required>
                    </div>
                    <div class="mb-3">
                        <label>No HP</label>
                        <input type="text" class="form-control" name="no_hp" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label>Angkatan</label>
                        <select class="form-select" name="angkatan" required>
                            <option value="">-- Pilih Angkatan --</option>
                            <?php
                            $query_angkatan = mysqli_query($conn, "SELECT * FROM tb_angkatan ORDER BY angkatan ASC");
                            while ($row2 = mysqli_fetch_array($query_angkatan)) {
                                echo '<option value="' . $row2['id_angkatan'] . '">' . $row2['angkatan'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Jurusan</label>
                        <select class="form-select" name="jurusan" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <?php
                            $query_jurusan = mysqli_query($conn, "SELECT * FROM tb_jurusan ");
                            while ($row2 = mysqli_fetch_array($query_jurusan)) {
                                echo '<option value="' . $row2['kode_jurusan'] . '">' . $row2['jurusan'].'</option>';
                            }
                            ?>
                        </select>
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

</html>
<?php
}
?>