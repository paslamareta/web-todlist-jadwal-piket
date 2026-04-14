<?php
// koneksi ke database
include "../../config/koneksi.php";

// ambil data user yang role_id = 2 
// dan belum punya jadwal piket (hari_piket masih NULL)
$data = mysqli_query($koneksi, "
SELECT * FROM users 
WHERE role_id=2 AND hari_piket IS NULL
");
?>

<!-- FORM untuk assign jadwal piket -->
<form action="proses_assign.php" method="POST">

  <!-- judul form -->
  <h5 class="mb-3 fw-bold">Assign Jadwal Piket</h5>

  <!-- PILIH USER -->
  <div class="mb-3">
    <label class="form-label">Pilih User</label>

    <!-- dropdown user yang belum punya jadwal -->
    <select name="user_id" class="form-control rounded-3" required>
      <option value="">-- Pilih User --</option>

      <?php 
      // looping data user dari database
      while($u = mysqli_fetch_assoc($data)) : 
      ?>
        <!-- setiap user ditampilkan sebagai option -->
        <option value="<?= $u['id'] ?>">
          <?= $u['username'] ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>

  <!-- PILIH HARI PIKET -->
  <div class="mb-3">
    <label class="form-label">Pilih Hari</label>

    <!-- pilihan hari untuk jadwal piket -->
    <select name="hari_piket" class="form-control rounded-3" required>
      <option value="Senin">Senin</option>
      <option value="Selasa">Selasa</option>
      <option value="Rabu">Rabu</option>
      <option value="Kamis">Kamis</option>
      <option value="Jumat">Jumat</option>
    </select>
  </div>

  <!-- BUTTON ACTION -->
 <div class="modal-actions">


    <!-- tombol simpan: kirim data ke proses_assign.php -->
    <button type="submit" name="assign" class="btn-save">
      Simpan
    </button>

    <!-- tombol batal: nutup modal tanpa submit -->
    <button type="button" class="btn-cancel" onclick="closeAssignModal()">
      Batal
    </button>
  </div>
</form>