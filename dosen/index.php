<?php
session_start();
require_once '../db/config.php';

$halaman = 'halaman_dosen';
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
        <title>DataTable - Mazer Admin Dashboard</title>

        <?php
        include '../style.php';
        ?>
    </head>

    <body>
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
                    <div class="page-title">
                        <div class="row">
                            <div class="col-12 col-md-6 order-md-1 order-last">
                                <h3>DataTable</h3>
                                <p class="text-subtitle text-muted">For user to check they list</p>
                            </div>
                            <div class="col-12 col-md-6 order-md-2 order-first">
                                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="index.html">DataTable</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Dosen</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                    <section class="section">
                        <div class="card">
                            <div class="card-header">
                                <h3>Table Dosen</h3>
                            </div>
                            <div class="card-body">
                                <button type="button" class="btn btn-info btn-md" data-bs-toggle="modal" data-bs-target="#modal-default"><i class="fas fa-plus"></i>Tambah Data</button>
                                <button type="button" class="btn btn-success btn-md" data-bs-toggle="modal" data-bs-target="#modal-import">
                                    <i class="fas fa-file-excel"></i> Import Data
                                </button>
                                <button type="button" class="btn btn-warning btn-md" data-bs-toggle="modal" data-bs-target="#modal-reset">
                                    <i class="fas fa-undo"></i> Reset Data
                                </button>
                                <a href="export_pdf.php" target="_blank" class="btn btn-danger btn-md">
                                    <i class="fas fa-download"></i> Export PDF
                                </a>
                                <a href="export_excel.php" target="_blank" class="btn btn-success btn-md">
                                    <i class="fas fa-download"></i> Export Excel
                                </a>
                                <p></p>
                                <table class="table table-striped" id="table1">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>NIDN</th>
                                            <th>Nama Dosen</th>
                                            <th>Gelar</th>
                                            <th>No HP</th>
                                            <th>Email</th>
                                            <th>Foto</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query_dosen = mysqli_query($conn, "SELECT * FROM tb_dosen") or die(mysqli_error($conn));
                                        $no = 1;
                                        $rv = mysqli_num_rows($query_dosen);
                                        if ($rv > 0) {
                                            while ($row = mysqli_fetch_array($query_dosen)) {
                                                $nidn = $row['nidn'];
                                        ?>
                                                <tr>
                                                    <td><?php echo $no++; ?></td>
                                                    <td><?php echo $row['nidn'] ?></td>
                                                    <td><?php echo $row['nama'] ?></td>
                                                    <td><?php echo $row['gelar'] ?></td>
                                                    <td><?php echo $row['no_hp'] ?></td>
                                                    <td><?php echo $row['email'] ?></td>
                                                    <td>
                                                        <?php
                                                        $foto = $row['foto'];
                                                        if ($foto == null) {
                                                            echo "<button id='button_foto' type='button' class='btn btn-outline-light btn-sm button_foto' data-bs-toggle='modal' data-bs-target='#modal-foto' 
                                                                    data-img='../template/img/mhs.jpg' 
                                                                    data-nidn='" . $row['nidn'] . "'>  
                                                                        <img src='../template/img/mhs.jpg' width='50px' height='50px'>
                                                                    </button>";
                                                        } else {
                                                            echo "<button id='button_foto' type='button' class='btn btn-outline-light btn-sm button_foto' data-bs-toggle='modal' data-bs-target='#modal-foto' 
                                                                    data-img='" . $row['foto'] . "' 
                                                                    data-nidn='" . $row['nidn'] . "'>  
                                                                        <img src='" . $row['foto'] . "' width='50px' height='50px'>
                                                                    </button>";
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-warning btn-md open-modal-button " data-bs-toggle="modal" data-bs-target="#modal-edit<?php echo $row['nidn']; ?>"><i class="bi bi-pencil-square"></i></button>
                                                        <button type="button" class="btn btn-danger btn-md" data-bs-toggle="modal" data-bs-target="#modal-hapus<?php echo $row['nidn']; ?>">
                                                            <i class="bi bi-trash"></i>
                                                        </button>

                                                        <div class="modal fade" id="modal-hapus<?php echo $row['nidn']; ?>">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content bg-danger">
                                                                    <div class="modal-header">
                                                                        <h4 class="modal-title">Hapus Data Dosen</h4>
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <form action="aksi.php" method="post">
                                                                            <p>Apakah Yakin Mau Menghapus Data Dosen?</p>
                                                                            <input type="number" class="form-control" id="nidn4" name="nidn" value="<?php echo $row['nidn']; ?>" hidden>
                                                                    </div>
                                                                    <div class="modal-footer justify-content-between">
                                                                        <button type="submit" name="hapus" class="btn btn-outline-light">hapus</button>
                                                                    </div>
                                                                    </form>
                                                                </div>
                                                                <!-- /.modal-content -->
                                                            </div>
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
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white;">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form action="aksi.php" method="POST" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <center>
                                        <img id="preview-foto" src="" alt="foto" class="img-fluid " width="200">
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

                <div class="modal fade" id="modal-reset">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="reset.php" method="POST" enctype="multipart/form-data">
                                <div class="modal-header " style="background-color: orange;">
                                    <h4 class="modal-title"><i class="fas fa-undo"></i> Reset Data Dosen</h4>
                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                        <i data-feather="x">X</i>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <b class="text-danger h5">Peringatan</b>
                                        Anda Akan Mereset Data Dosen, Apakah Anda Yakin? <br>
                                        Data yang sudah di reset tidak bisa di rollback!!
                                    </div>
                                    <div class="form-group">
                                        <input type="password" name="password" placeholder="ketik password untuk mengkonfirmasi aksi" class="form-control" required>
                                    </div>
                                </div>
                                <div class="modal-footer justify-content-between">
                                    <button type="submit" name="reset" class="btn btn-warning btn-block"><i class="fas fa-undo"></i>
                                        <font color="black"> <b>Reset Data</b></font>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


                <div class="modal fade" id="modal-import">
                    <div class="modal-dialog modal-md">
                        <div class="modal-content">
                            <div class="modal-header" style="background-color: green;">
                                <div class="modal-title">
                                    <h4><b><i class="fas fa-file-excel"></i> Import Data Mahasiswa</b></h4>
                                </div>
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <i data-feather="x">X</i>
                                </button>
                            </div>
                            <div class="modal-body">
                                <form action="import.php" method="post" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label for="">Ambil File Excel</label>
                                        <input type="file" name="file-import" accept=".xlsx, .xls" class="form-control" required>
                                    </div>
                            </div>
                            <div class="modal-footer">
                                <a href="download_file_import.php" class="btn btn-success"><i class="fas fa-file"></i>Download Template Import</a>
                                <button type="submit" name="import" class="btn btn-success"> <i class="fas fa-upload"></i> Import File</button>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>



                <!-- <div class="modal fade" id="modal-import">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="import.php" method="POST" enctype="multipart/form-data">
                        <div class="modal-header">
                            <h4 class="modal-title"><i class="fas fa-download"></i> Import Data Dosen</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Pilih File (Excel/CSV)</label>
                                <input type="file" name="file_excel" class="form-control" required>
                                <small class="text-muted">Format: .xlsx / .xls / .csv</small>
                            </div>
                        </div>
                        <div class="modal-footer justify-content-between">
                            <button type="submit" class="btn btn-success btn-block"><i class="fas fa-upload"></i> Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div> -->


                <div class="modal fade" id="modal-default">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title"><i class="fas fa-plus"></i> Tambah Data Mahasiswa</h4>
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <i data-feather="x">X</i>
                                </button>
                            </div>
                            <div class="modal-body">

                                <!-- /.card-header -->
                                <!-- form start -->

                                <form action="aksi.php" method="POST">
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">NIDN</label>
                                            <input type="text" class="form-control" id="nidn" name="nidn" maxlength="10" placeholder="Masukan NIDN" require>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Nama Dosen</label>
                                            <input type="text" class="form-control" id="nama" name="nama" maxlength="50" placeholder="Masukan Nama Dosen" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Gelar</label>
                                            <input type="text" class="form-control" id="gelar" name="gelar" maxlength="30" placeholder="Masukkan Gelar" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">No HP</label>
                                            <input type="text" class="form-control" id="no_hp" name="no_hp" maxlength="30" placeholder="Masukkan No HP" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" maxlength="25" placeholder="Masukkan Email" required>
                                        </div>
                                    </div>
                                    <!-- /.card-body -->

                            </div>
                            <div class="modal-footer justify-content-between">
                                <button type="submit" name="simpan" class="btn btn-primary btn-block"><i class="fas fa-save"></i> Save changes</button>
                            </div>
                            </form>


                            <!-- /.modal-content -->
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>


                <div class="modal fade" id="modal-edit">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title"><i class="fas fa-edit"></i> Edit Data Dosen</h4>
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <i data-feather="x">X</i>
                                </button>
                            </div>
                            <div class="modal-body">

                                <!-- /.card-header -->
                                <!-- form start -->

                                <form action="aksi.php" method="POST">
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">NIDN</label>
                                            <input type="text" class="form-control" id="nidn2" maxlength="10" placeholder="Masukan NIDN" disabled>
                                            <input type="text" class="form-control" id="nidn3" name="nidn" maxlength="10" hidden>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Nama Dosen</label>
                                            <input type="text" class="form-control" id="nama2" name="nama" maxlength="100" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Gelar</label>
                                            <input type="text" class="form-control" id="gelar2" name="gelar" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">No HP</label>
                                            <input type="text" class="form-control" id="no_hp2" name="no_hp" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="exampleInputPassword1">Email</label>
                                            <input type="email" class="form-control" id="email2" name="email" required>
                                        </div>
                                    </div>
                                    <!-- /.card-body -->


                                    <div class="modal-footer justify-content-between">
                                        <button type="submit" name="edit" class="btn btn-primary btn-block"><i class="fas fa-edit"></i> Edit changes</button>
                                    </div>
                                </form>
                            </div>
                            <!-- /.modal-content -->
                        </div>
                        <!-- /.modal-content -->
                    </div>
                    <!-- /.modal-dialog -->
                </div>


                <?php
                include '../footer.php';
                ?>
            </div>
        </div>
        <?php
        include '../script.php';
        ?>

         <script type="text/javascript">
        $(document).on('click', '.button_foto', function() {
            var button = $(this); // tombol yang dipencet
            var foto = button.data('img');
            var nidn = button.data('nidn');

            console.log("foto:", foto);
            console.log("nidn:", nidn);

            $('#modal-foto').find("input[name='nidn']").val(nidn);
            $('#modal-foto').find("#preview-foto").attr("src", foto);
        });
    </script>
    </body>

    </html>

<?php
}
?>