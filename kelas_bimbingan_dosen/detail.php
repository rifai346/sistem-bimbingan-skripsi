<?php
session_start();
require_once '../db/config.php';

$halaman = 'kelas_bimbingan_dosen';
if ($_SESSION['peran'] != '1') {
    session_destroy();
    header("location:../auth");
    exit;
} else {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mahasiswa - Dashboard</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

        <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
        <?php include '../style.php'; ?>
        <style>
            .card.disabled-overlay {
                position: relative;
                opacity: 0.6;
                /* Biar terlihat tidak aktif */
                pointer-events: none;
                /* Supaya tidak bisa di-klik */
            }

            .card.disabled-overlay::after {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(255, 255, 255, 0.5);
                /* overlay putih transparan */
                border-radius: 0.5rem;
                /* mengikuti sudut card */
            }
        </style>
    </head>

    <body>
        <div id="app">
            <?php include '../sidebar.php'; ?>
            <div id="main">
                <?php include '../navbar.php'; ?>
                <header class="mb-3">
                    <a href="#" class="burger-btn d-block d-xl-none">
                        <i class="bi bi-justify fs-3"></i>
                    </a>
                </header>

                <div class="page-heading">
                    <div class="page-title">
                        <div class="row">
                            <div class="col-12 col-md-6 order-md-1 order-last">
                                <h3>Kelas Bimbingan Dosen</h3>
                                <p class="text-muted">Kelas Bimbingan</p>
                            </div>
                            <div class="col-12 col-md-6 order-md-2 order-first">
                                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="index.php">Kelas Bimbingan</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Dosen</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>

                    <section class="section">
                        <div class="card">
                            <div class="card-header">
                                <h5>Kelas Bimbingan</h5>
                            </div>
                            <div class="card-body">
                                <?php
                                $kelas = $_GET['id'];
                                $nidn = $_SESSION['username'];
                                $query_kelas = mysqli_query($conn, "SELECT * FROM tb_kelas_bimbingan where id = '$kelas'") or die(mysqli_error($conn));
                                $row_kelas = mysqli_fetch_array($query_kelas);
                                $status_bimbingan = $row_kelas['status'];

                                $query_dosen_pembimbing1 = mysqli_query($conn, "SELECT dp.*, d.nidn, d.nama, d.gelar FROM tb_dosen_pembimbing dp  JOIN tb_dosen d ON dp.nidn = d.nidn WHERE dp.id_kelas_bimbingan = '$kelas' AND dp.level = '1' ") or die(mysqli_error($conn));
                                $query_dosen_pembimbing2 = mysqli_query($conn, "SELECT dp.*, d.nidn, d.nama, d.gelar FROM tb_dosen_pembimbing dp  JOIN tb_dosen d ON dp.nidn = d.nidn WHERE dp.id_kelas_bimbingan = '$kelas' AND dp.level = '2' ") or die(mysqli_error($conn));
                                $row_dosen1 = mysqli_fetch_array($query_dosen_pembimbing1);
                                $row_dosen2 = mysqli_fetch_array($query_dosen_pembimbing2);
                                $id_dosen1 = $row_dosen1["id"];
                                $id_dosen2 = $row_dosen2["id"];

                                $query_mahasiswa = mysqli_query($conn, "SELECT MIN(dp.id) AS id_dosen_pembimbing, m.nim, m.nama_mahasiswa, m.foto FROM tb_dosen_pembimbing dp  JOIN tb_mahasiswa m ON dp.nim = m.nim WHERE dp.id_kelas_bimbingan = '$kelas' GROUP BY dp.nim ") or die(mysqli_error($conn));
                                $row_mahasiswa = mysqli_fetch_array($query_mahasiswa);

                                ?>
                                <a href="../kelas_bimbingan_dosen/" class="btn btn-primary btn-md"><i class="bi bi-arrow-left">Kembali</i></a>
                                <div class="text-center mb-3">
                                    <h4 class="mb-1"><?= $row_kelas['judul']; ?></h4>
                                    <h6 class="text-muted"><?= $row_mahasiswa['nim'] . ' - ' . $row_mahasiswa['nama_mahasiswa']; ?></h6>
                                </div>

                                <!-- Progress Bar -->
                                <?php
                                $progress = round((($status_bimbingan + 1) / 6) * 100);

                                // Tentukan warna progress bar
                                if ($progress <= 30) {
                                    $progressClass = "bg-danger"; // merah
                                } elseif ($progress <= 60) {
                                    $progressClass = "bg-warning"; // kuning
                                } else {
                                    $progressClass = "bg-success"; // hijau
                                }
                                ?>
                                <div class="card mb-3">
                                    <div class="card-header">
                                        <h6 class="mb-0">Progress Bimbingan</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="progress">
                                            <div class="progress-bar progress-label <?= $progressClass ?>"
                                                role="progressbar"
                                                style="width: <?= $progress; ?>%"
                                                aria-valuenow="<?= $progress; ?>"
                                                aria-valuemin="0" aria-valuemax="100">
                                                <?= $progress; ?>%
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="card-body">
                                            <h6 class="mb-1">
                                                Dosen Pembimbing 1:
                                                <?= $row_dosen1['nidn'] . ' - ' . $row_dosen1['nama'] . ' ' . $row_dosen1['gelar']; ?>
                                            </h6>
                                        </div>
                                        <div class="card collapse-icon accordion-icon-rotate">

                                            <div class="card-content">
                                                <div class="card-body">
                                                    <div class="accordion" id="cardAccordion">
                                                        <?php
                                                        $progres = ['Judul', 'Bab I', 'Bab II', 'Bab III', 'Bab IV', 'Bab V'];
                                                        $heading = ['headingOne', 'headingTwo', 'headingThree', 'headingFour', 'headingFive', 'headingSix'];
                                                        $collapse = ['collapseOne', 'collapseTwo', 'collapseThree', 'collapseFour', 'collapseFive', 'collapseSix'];
                                                        for ($i = 0; $i < 6; $i++) {
                                                        ?>
                                                            <div class="card <?= ($status_bimbingan != $i) ? 'collapse-header ' . (($status_bimbingan <= $i) ? 'disabled-overlay' : '') : 'open' ?>">
                                                                <div class="card-header" id="<?= $heading[$i]; ?>" data-bs-toggle="collapse"
                                                                    data-bs-target="#<?= $collapse[$i]; ?>" aria-expanded="<?= ($status_bimbingan != $i) ? 'false' : 'true' ?>"
                                                                    aria-controls="<?= $collapse[$i]; ?>" role="button" style="background-color: #5a8dee; color:aliceblue;">
                                                                    <span class="collapsed collapse-title"><i class="bi bi-arrow-down"></i><?= $progres[$i]; ?></span>
                                                                </div>

                                                                <div id="<?= $collapse[$i]; ?>" class="collapse <?= ($status_bimbingan != $i) ? '' : 'show' ?> pt-1" aria-labelledby="<?= $heading[$i]; ?>"
                                                                    data-parent="#cardAccordion">
                                                                    <div class="card-body">
                                                                        <div class="card">
                                                                            <div class="card-header">
                                                                                <div class="media d-flex align-items-center">
                                                                                    <div class="avatar me-3">
                                                                                        <img src=" <?= $row_mahasiswa['foto'] == null ? '../template/img/mhs.jpg' : $row_mahasiswa['foto']; ?>" alt="" srcset="">
                                                                                        <span class="avatar-status bg-success"></span>
                                                                                    </div>
                                                                                    <div class="name flex-grow-1">

                                                                                        <h6 class="mb-0"><?= $row_mahasiswa['nama_mahasiswa']; ?></h6>
                                                                                        <span class="text-xs">Online</span>
                                                                                    </div>
                                                                                    <button class="btn btn-sm">
                                                                                        <i data-feather="x"></i>
                                                                                    </button>
                                                                                </div>
                                                                            </div>

                                                                            <div class="card-body pt-4 bg-grey">
                                                                                <div class="chat-content overflow-auto" style="max-height: 350px;">
                                                                                    <?php
                                                                                    $kelas = $_GET['id'];
                                                                                    $query_detail = mysqli_query($conn, "SELECT * FROM tb_detail_bimbingan WHERE id_kelas_bimbingan = '$kelas' AND status = '$i' AND id_dospem = '$id_dosen1' ") or die(mysqli_error($conn));

                                                                                    if (mysqli_num_rows($query_detail) > 0) {
                                                                                        while ($row_detail = mysqli_fetch_array($query_detail)) {
                                                                                            if ($row_detail['nim'] == null) {
                                                                                    ?>

                                                                                                <div class="chat">
                                                                                                    <div class="chat-body">
                                                                                                        <?php
                                                                                                        if ($row_detail['pesan'] == null) {
                                                                                                        ?>
                                                                                                            <div class="chat-message"><a href="<?= $row_detail['file']; ?>" class="btn btn-light btn-sm" target="_blank"><i class="bi bi-cloud-arrow-down"></i> Download File</a></div>
                                                                                                        <?php
                                                                                                        } else {
                                                                                                        ?>
                                                                                                            <div class="chat-message"><?= $row_detail['pesan']; ?></div>
                                                                                                        <?php
                                                                                                        }
                                                                                                        ?>

                                                                                                    </div>
                                                                                                </div>
                                                                                            <?php
                                                                                            } else {
                                                                                            ?>
                                                                                                <div class="chat chat-left">
                                                                                                    <div class="chat-body">
                                                                                                        <?php
                                                                                                        if ($row_detail['pesan'] == null) {
                                                                                                        ?>
                                                                                                            <div class="chat-message"><a href="<?= $row_detail['file']; ?>" class="btn btn-light btn-sm" target="_blank"><i class="bi bi-cloud-arrow-down"></i> Download File</a></div>
                                                                                                        <?php
                                                                                                        } else {
                                                                                                        ?>
                                                                                                            <div class="chat-message"><?= $row_detail['pesan']; ?></div>
                                                                                                        <?php
                                                                                                        }
                                                                                                        ?>
                                                                                                    </div>
                                                                                                </div>
                                                                                    <?php
                                                                                            }
                                                                                        }
                                                                                    }
                                                                                    ?>



                                                                                </div>
                                                                            </div>
                                                                            <?php
                                                                            if ($row_kelas['status'] == $i) {
                                                                                if ($nidn == $row_dosen1['nidn']) {
                                                                            ?>
                                                                                    <div class="card-footer">
                                                                                        <form action="aksi.php" method="post">
                                                                                            <div class="message-form d-flex flex-direction-column align-items-center">
                                                                                                <a href="http://" class="black"><i data-feather="smile"></i></a>
                                                                                                <div class="d-flex flex-grow-1 ml-4">
                                                                                                    <input type="hidden" name="id_kelas_bimbingan" value="<?= $kelas; ?>" class="form-control" placeholder="Type your message..">
                                                                                                    <input type="hidden" name="nidn" value="<?= $row_dosen1['nidn']; ?>" class="form-control" placeholder="Type your message..">
                                                                                                    <input type="hidden" name="id_dospem" class="form-control" value="<?= $row_dosen1['id']; ?>" hidden>
                                                                                                    <input type="text" name="pesan" class="form-control" placeholder="Type your message..">
                                                                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#modal-file" class="btn btn-secondary"><i class="bi bi-file-earmark-arrow-up-fill"></i></button>
                                                                                                    <button type="submit" name="btn_pesan" class="btn btn-success d-flex align-items-center justify-content-center ml-2">
                                                                                                        <i class="bi bi-send"></i>
                                                                                                    </button>

                                                                                                </div>
                                                                                            </div>
                                                                                        </form>
                                                                                    </div>
                                                                                    <div class="row m-2">
                                                                                        <div class="col-lg-3">
                                                                                            <a href="aksi.php?id_kelas_bimbingan=<?= $kelas; ?>" onclick="return confirm('Apakah anda yakin ingin menyetujui bimbingan ini?')" class="btn btn-primary btn-sm"><i class="bi bi-check">ACC</i></a>
                                                                                        </div>
                                                                                    </div>
                                                                            <?php
                                                                                }
                                                                            }
                                                                            ?>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php
                                                        }
                                                        ?>


                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="card-body">
                                            <h6 class="mb-1">
                                                Dosen Pembimbing 2:
                                                <?= $row_dosen2['nidn'] . ' - ' . $row_dosen2['nama'] . ' ' . $row_dosen1['gelar']; ?>
                                            </h6>
                                        </div>
                                        <div class="card collapse-icon accordion-icon-rotate">

                                            <div class="card-content">
                                                <div class="card-body">
                                                    <div class="accordion" id="cardAccordion">
                                                        <?php
                                                        $progres = ['Judul', 'Bab I', 'Bab II', 'Bab III', 'Bab IV', 'Bab V'];
                                                        $heading = ['headingOne', 'headingTwo', 'headingThree', 'headingFour', 'headingFive', 'headingSix'];
                                                        $collapse = ['collapseOne', 'collapseTwo', 'collapseThree', 'collapseFour', 'collapseFive', 'collapseSix'];
                                                        for ($i = 0; $i < 6; $i++) {
                                                        ?>
                                                            <div class="card <?= ($status_bimbingan != $i) ? 'collapse-header ' . (($status_bimbingan <= $i) ? 'disabled-overlay' : '') : 'open' ?>">
                                                                <div class="card-header" id="<?= $heading[$i]; ?>" data-bs-toggle="collapse"
                                                                    data-bs-target="#<?= $collapse[$i]; ?>" aria-expanded="<?= ($status_bimbingan != $i) ? 'false' : 'true' ?>"
                                                                    aria-controls="<?= $collapse[$i]; ?>" role="button" style="background-color: #5a8dee; color:aliceblue;">
                                                                    <span class="collapsed collapse-title"><i class="bi bi-arrow-down"></i><?= $progres[$i]; ?></span>
                                                                </div>

                                                                <div id="<?= $collapse[$i]; ?>" class="collapse <?= ($status_bimbingan != $i) ? '' : 'show' ?> pt-1" aria-labelledby="<?= $heading[$i]; ?>"
                                                                    data-parent="#cardAccordion">
                                                                    <div class="card-body">
                                                                        <div class="card">
                                                                            <div class="card-header">
                                                                                <div class="media d-flex align-items-center">
                                                                                    <div class="avatar me-3">
                                                                                        <img src=" <?= $row_mahasiswa['foto'] == null ? '../template/img/mhs.jpg' : $row_mahasiswa['foto']; ?>" alt="" srcset="">
                                                                                        <span class="avatar-status bg-success"></span>
                                                                                    </div>
                                                                                    <div class="name flex-grow-1">

                                                                                        <h6 class="mb-0"><?= $row_mahasiswa['nama_mahasiswa']; ?></h6>
                                                                                        <span class="text-xs">Online</span>
                                                                                    </div>
                                                                                    <button class="btn btn-sm">
                                                                                        <i data-feather="x"></i>
                                                                                    </button>
                                                                                </div>
                                                                            </div>

                                                                            <div class="card-body pt-4 bg-grey">
                                                                                <div class="chat-content overflow-auto" style="max-height: 350px;">
                                                                                    <?php
                                                                                    $kelas = $_GET['id'];
                                                                                    $query_detail = mysqli_query($conn, "SELECT * FROM tb_detail_bimbingan WHERE id_kelas_bimbingan = '$kelas' AND status = '$i' AND id_dospem = '$id_dosen2'") or die(mysqli_error($conn));

                                                                                    if (mysqli_num_rows($query_detail) > 0) {
                                                                                        while ($row_detail = mysqli_fetch_array($query_detail)) {
                                                                                            if ($row_detail['nim'] == null) {
                                                                                    ?>

                                                                                                <div class="chat">
                                                                                                    <div class="chat-body">
                                                                                                        <?php
                                                                                                        if ($row_detail['pesan'] == null) {
                                                                                                        ?>
                                                                                                            <div class="chat-message"><a href="<?= $row_detail['file']; ?>" class="btn btn-light btn-sm" target="_blank"><i class="bi bi-cloud-arrow-down"></i> Download File</a></div>
                                                                                                        <?php
                                                                                                        } else {
                                                                                                        ?>
                                                                                                            <div class="chat-message"><?= $row_detail['pesan']; ?></div>
                                                                                                        <?php
                                                                                                        }
                                                                                                        ?>

                                                                                                    </div>
                                                                                                </div>
                                                                                            <?php
                                                                                            } else {
                                                                                            ?>
                                                                                                <div class="chat chat-left">
                                                                                                    <div class="chat-body">
                                                                                                        <?php
                                                                                                        if ($row_detail['pesan'] == null) {
                                                                                                        ?>
                                                                                                            <div class="chat-message"><a href="<?= $row_detail['file']; ?>" class="btn btn-light btn-sm" target="_blank"><i class="bi bi-cloud-arrow-down"></i> Download File</a></div>
                                                                                                        <?php
                                                                                                        } else {
                                                                                                        ?>
                                                                                                            <div class="chat-message"><?= $row_detail['pesan']; ?></div>
                                                                                                        <?php
                                                                                                        }
                                                                                                        ?>
                                                                                                    </div>
                                                                                                </div>
                                                                                    <?php
                                                                                            }
                                                                                        }
                                                                                    }
                                                                                    ?>



                                                                                </div>
                                                                            </div>
                                                                            <?php
                                                                            if ($row_kelas['status'] == $i) {
                                                                                if ($nidn == $row_dosen2['nidn']) {
                                                                            ?>
                                                                                    <div class="card-footer">
                                                                                        <form action="aksi.php" method="post">
                                                                                            <div class="message-form d-flex flex-direction-column align-items-center">
                                                                                                <a href="http://" class="black"><i data-feather="smile"></i></a>
                                                                                                <div class="d-flex flex-grow-1 ml-4">
                                                                                                    <input type="hidden" name="id_kelas_bimbingan" value="<?= $kelas; ?>" class="form-control" placeholder="Type your message..">
                                                                                                    <input type="hidden" name="nidn" value="<?= $row_dosen2['nidn']; ?>" class="form-control" placeholder="Type your message..">
                                                                                                    <input type="hidden" name="id_dospem" class="form-control" value="<?= $row_dosen2['id']; ?>" hidden>
                                                                                                    <input type="text" name="pesan" class="form-control" placeholder="Type your message..">
                                                                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#modal-file" class="btn btn-secondary"><i class="bi bi-file-earmark-arrow-up-fill"></i></button>
                                                                                                    <button type="submit" name="btn_pesan" class="btn btn-success d-flex align-items-center justify-content-center ml-2">
                                                                                                        <i class="bi bi-send"></i>
                                                                                                    </button>

                                                                                                </div>
                                                                                            </div>
                                                                                        </form>
                                                                                    </div>
                                                                                    <div class="row m-2">
                                                                                        <div class="col-lg-3">
                                                                                            <a href="aksi.php?id_kelas_bimbingan=<?= $kelas; ?>" onclick="return confirm('Apakah anda yakin ingin menyetujui bimbingan ini?')" class="btn btn-primary btn-sm"><i class="bi bi-check">ACC</i></a>
                                                                                        </div>
                                                                                    </div>
                                                                            <?php
                                                                                }
                                                                            }
                                                                            ?>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php
                                                        }
                                                        ?>


                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </section>
                </div>
                <?php include '../footer.php'; ?>
            </div>


        </div>


        <div class="modal fade" id="modal-file">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header" style="background-color: #ff0000;">
                        <h4 class="modal-title">
                            <i class="fas fa-undo" style="color: white;"></i>
                            <font color="white">
                                Kirim Pesan File
                            </font>
                        </h4>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close" style="color: white;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="aksi.php" method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                            <input type="hidden" name="id_kelas" class="form-control" id="id_kelas" value="<?= $kelas; ?>" hidden>
                            <input type="hidden" name="nidn" class="form-control" id="nidn" value="<?= $nidn; ?>" hidden>
                            <div class="form-group">
                                <label for="exampleInputFile">File input</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" name="file" class="custom-file-input" accept=".pdf, application/pdf, .doc, .docx" id="exampleInputFile">
                                        <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="simpan_file" class="btn btn-danger btn-md btn-block">
                                <i class="fas fa-save"> Simpan</i>
                            </button>
                        </div>
                    </form>
                </div>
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