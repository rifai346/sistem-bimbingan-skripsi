<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Test Modal Bootstrap 5</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">

  <!-- Tombol Buka Modal -->
  <button type="button" 
          class="btn btn-primary open-modal-button"
          data-bs-toggle="modal" 
          data-bs-target="#modal-edit"
          data-nim="12345"
          data-nama="Budi"
          data-nohp="08123456789"
          data-email="budi@example.com"
          data-angkatan="2022">
    Edit Mahasiswa
  </button>

  <!-- Modal -->
  <div class="modal fade" id="modal-edit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Mahasiswa</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form>
            <div class="mb-2">
              <label class="form-label">NIM</label>
              <input type="text" id="nim2" class="form-control">
            </div>
            <div class="mb-2">
              <label class="form-label">Nama</label>
              <input type="text" id="nama_mahasiswa2" class="form-control">
            </div>
            <div class="mb-2">
              <label class="form-label">No HP</label>
              <input type="text" id="no_hp2" class="form-control">
            </div>
            <div class="mb-2">
              <label class="form-label">Email</label>
              <input type="email" id="email2" class="form-control">
            </div>
            <div class="mb-2">
              <label class="form-label">Angkatan</label>
              <input type="text" id="angkatan2" class="form-control">
            </div>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
          <button type="button" class="btn btn-primary">Simpan</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Script untuk isi data ke form saat tombol diklik
    document.addEventListener("click", function(e) {
      if (e.target.closest(".open-modal-button")) {
        const btn = e.target.closest(".open-modal-button");
        document.getElementById("nim2").value = btn.dataset.nim;
        document.getElementById("nama_mahasiswa2").value = btn.dataset.nama;
        document.getElementById("no_hp2").value = btn.dataset.nohp;
        document.getElementById("email2").value = btn.dataset.email;
        document.getElementById("angkatan2").value = btn.dataset.angkatan;
      }
    });
  </script>

</body>
</html>
