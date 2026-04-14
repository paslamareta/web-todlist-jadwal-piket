<?php
session_start();

// KONEKSI DATABASE
include "../../config/koneksi.php";

// include "../../config/auth.php"; 
// (opsional) kalau mau pakai sistem auth terpisah

// CEK LOGIN + ROLE
// hanya role_id = 2 (siswa) yang boleh masuk
if (!isset($_SESSION['username']) || $_SESSION['role_id'] != 2) {
    header("Location: ../../login.php");
    exit;
}

// (OPSIONAL) NON-AKTIFKAN CACHE
// dipakai kalau mau halaman selalu fresh (tidak pakai cache browser)
// header("Cache-Control: no-store, no-cache, must-revalidate");
// header("Pragma: no-cache");
// header("Expires: 0");

// AMBIL DATA USER LOGIN
$user_id = $_SESSION['user_id']; // ambil id dari session

$query = mysqli_query($koneksi, "SELECT * FROM users WHERE id='$user_id'");
$data = mysqli_fetch_assoc($query);

// VALIDASI DATA USER
if (!$data) {
    echo "Data siswa tidak ditemukan.";
    exit;
}

// SET TIMEZONE
date_default_timezone_set('Asia/Jakarta');

// AMBIL HARI SEKARANG (ENGLISH)
$hari_sekarang = strtolower(date('l')); 

// paksa jadi Jumat (untuk testing)
// $hari_sekarang = 'friday';

// KONVERSI HARI KE INDONESIA
$hari_map = [
    'monday' => 'senin',
    'tuesday' => 'selasa',
    'wednesday' => 'rabu',
    'thursday' => 'kamis',
    'friday' => 'jumat',
    'saturday' => 'sabtu',
    'sunday' => 'minggu'
];

// HASIL HARI DALAM BAHASA INDONESIA
$hari_ini = $hari_map[$hari_sekarang];

// AMBIL HARI PIKET USER
$hari_piket = strtolower($data['hari_piket']);

// STATUS ASSIGN USER
$status_assign = $data['status_assign'];

// CEK APAKAH HARI INI PIKET DIA
$is_hari_piket = ($status_assign == 'sudah' && $hari_ini == $hari_piket);

// CEK BELUM DI-ASSIGN
if($data['status_assign'] != 'sudah'){
    $belum_assign = true;
}else{
    $belum_assign = false;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/siswa.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <div class="header-content">
    <!--  BAGIAN KIRI HEADER  -->
    <div class="header-left">
        <!-- ICON KALENDER -->
        <div class="icon-box">
            <i class="bi bi-calendar"></i> 
        </div>

        <!-- JUDUL + INFO -->
        <div>
            <h2>Dashboard Siswa</h2>
            <small>
                <!-- keterangan umum -->
                Jadwal Piket Kamu: Setiap minggu, hari yang sama.
                <!-- KONDISI: kalau hari ini jadwal dia -->
                <?php if($is_hari_piket): ?>
                    <b style="color:#2563eb;">
                        Hari ini adalah hari piket kamu!
                    </b>
                <?php endif; ?>
            </small>
        </div>
    </div>

    <!--  BAGIAN KANAN HEADER  -->
    <div class="actions">
    <!-- TOMBOL TAMBAH TUGAS -->
    <!-- hanya muncul kalau hari ini jadwal piket -->
    <?php if($is_hari_piket): ?>
    <button class="btn-add" onclick="openPopup()">
        + Tambah Tugas
    </button>
    <?php endif; ?>
    <!-- INFO USER LOGIN -->
    <div class="user-info">
        <i class="bi bi-person"></i>
        Halo, <?= $data['username'] ?> <!-- ambil dari database -->
    </div>
    <!-- LOGOUT -->
    <a href="../../logout.php" class="logout">
        Keluar
    </a>

</div>
</div>
</div>

<!-- CONTAINER UTAMA -->
<div class="container">
    <!-- JUDUL STATUS -->
    <h4 class="status-title">
        <span class="title-line"></span>
        <!-- tampilkan hari sekarang -->
        Status Piket Hari Ini (<?= ucfirst($hari_ini) ?>)
    </h4>
    <!-- KONDISI UTAMA -->
    <!-- kalau hari ini adalah jadwal piket dia -->
    <?php if($is_hari_piket): ?>

    <!-- POPUP TAMBAH TUGAS -->
<div id="popup" class="popup">
  <!-- container isi popup -->
  <div class="popup-content modern-popup">
    <!-- judul popup -->
    <h3>Tugas Baru</h3>

    <!-- FORM TAMBAH DATA -->
    <form method="POST" enctype="multipart/form-data" action="tambah_tugas.php">
      <!-- method POST → kirim data ke server -->
      <!-- enctype multipart → WAJIB kalau ada upload file -->

      <!-- INPUT JUDUL -->
      <label>Nama Tugas</label>
      <input 
        type="text" 
        name="title" 
        placeholder="Judul tugas" 
        required>

      <!-- INPUT DESKRIPSI -->
      <label>Deskripsi</label>
      <textarea 
        name="description" 
        placeholder="Deskripsi tugas" 
        required></textarea>

      <!-- INPUT FILE -->
      <label>Lampiran/File</label>
      <input 
        type="file" 
        name="file" 
        accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx" 
        required>
    
      <!-- PILIH STATUS -->
      <label>Status</label>
      <select name="status">
        <option value="open">Open</option>
        <option value="in_progress">In Progress</option>
        <option value="done">Done</option>
      </select>

      <!-- TOMBOL -->
      <div class="popup-buttons">
        <!-- SIMPAN -->
        <button type="submit" class="btn-save">
          Simpan
        </button>

        <!-- BATAL -->
        <button 
          type="button" 
          onclick="closePopup()" 
          class="btn-cancel">
          Batal
        </button>
      </div>
   </form>
  </div>
</div>

<!-- KALAU HARI INI JADWAL DIA -->
<!--  KANBAN BOARD  -->
<div class="kanban">
    <!-- OPEN  -->
    <div class="column open">
        <div class="column-header">
            <i class="bi bi-folder"></i>
            Open
        </div>

    <?php
    // ambil tugas dengan status OPEN milik user ini (minggu sekarang)
    $open = mysqli_query($koneksi, "
        SELECT * FROM tugas 
        WHERE user_id='$user_id' 
        AND status='open'
        AND YEARWEEK(tanggal_tugas, 1) = YEARWEEK(CURDATE(), 1)
    ");

    // kalau ada data
    if(mysqli_num_rows($open) > 0):
        while($row = mysqli_fetch_assoc($open)):
    ?>

    <!--  CARD TUGAS  -->
    <div class="card">
        <b><?= $row['title'] ?></b>
        <p><?= $row['description'] ?></p>
        <?php
        // ambil file attachment
        $file = $row['attachment'];
        // ambil ekstensi file (jpg, pdf, dll)
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        ?>
        <!-- TAMPILKAN FILE BERDASARKAN TIPE  -->
        <?php if(in_array($ext, ['jpg','jpeg','png'])): ?>
            <!-- kalau gambar -->
            <a href="javascript:void(0)" 
               onclick="showImg('../../assets/uploads/<?= $file ?>')">
                Lihat Gambar
            </a>
        <?php elseif($ext == 'pdf'): ?>
            <!-- kalau pdf -->
            <a href="../../assets/uploads/<?= $file ?>" target="_blank">
                Lihat PDF
            </a>
        <?php elseif(in_array($ext, ['doc','docx'])): ?>
            <!-- kalau word -->
            <a href="../../assets/uploads/<?= $file ?>">
                Download Word
            </a>
        <?php elseif(in_array($ext, ['xls','xlsx'])): ?>
            <!-- kalau excel -->
            <a href="../../assets/uploads/<?= $file ?>">
                Download Excel
            </a>
        <?php endif; ?>

        <?php
        // ambil hari dari tanggal tugas
        $hari_en = date('l', strtotime($row['tanggal_tugas']));
        $hari_id = $hari_map[strtolower($hari_en)];
        // mapping bulan ke indonesia
        $bulan_map = [
            'Jan'=>'Januari','Feb'=>'Februari','Mar'=>'Maret','Apr'=>'April',
            'May'=>'Mei','Jun'=>'Juni','Jul'=>'Juli','Aug'=>'Agustus',
            'Sep'=>'September','Oct'=>'Oktober','Nov'=>'November','Dec'=>'Desember'
        ];
        $bulan_en = date('M', strtotime($row['tanggal_tugas']));
        $bulan_id = $bulan_map[$bulan_en];
        ?>

        <!--  TANGGAL  -->
        <small>
            <?= ucfirst($hari_id) ?>,
            <?= date('d', strtotime($row['tanggal_tugas'])) ?>
            <?= $bulan_id ?>
            <?= date('Y', strtotime($row['tanggal_tugas'])) ?>
        </small>

        <!--  AKSI -->
        <div style="margin-top:10px;">
            <!-- EDIT -->
            <a href="#" onclick="openEditPopup(
                '<?= $row['id'] ?>',
                '<?= $row['title'] ?>',
                '<?= $row['description'] ?>',
                '<?= $row['status'] ?>',
                '<?= $row['attachment'] ?>'
            )">Edit</a>
            <span style="color:#9ca3af;">|</span>

            <!-- HAPUS -->
            <a href="#" onclick="confirmHapus(<?= $row['id'] ?>)">
                Hapus
            </a>
        </div>
    </div>

    <?php endwhile; else: ?>
        <!-- kalau kosong -->
        <div class="empty">
            <i class="bi bi-pencil"></i>
            <p>Belum ada tugas</p>
            <small>Segera tambahkan tugas baru kamu sekarang!</small>
        </div>
    <?php endif; ?>
    </div>

   <!--  IN PROGRESS  -->
<div class="column progress">
    <!-- HEADER KOLOM -->
    <div class="column-header">
        <i class="bi bi-clock"></i>
        In Progress 
    </div>

<?php
// Ambil tugas milik user yang statusnya "in_progress"
// dan hanya untuk minggu ini
$in_progress = mysqli_query($koneksi, "
    SELECT * FROM tugas 
    WHERE user_id='$user_id' 
    AND status='in_progress'
    AND YEARWEEK(tanggal_tugas, 1) = YEARWEEK(CURDATE(), 1)
");

// CEK ADA DATA ATAU TIDAK
if(mysqli_num_rows($in_progress) > 0):
    // LOOPING DATA
    while($row = mysqli_fetch_assoc($in_progress)):
?>

    <!--  CARD TUGAS  -->
    <div class="card">
        <b><?= $row['title'] ?></b>
        <p><?= $row['description'] ?></p>
        <?php
        //  CEK FILE 
        $file = $row['attachment'];
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        ?>

        <?php if(in_array($ext, ['jpg','jpeg','png'])): ?>
            <!-- Kalau gambar -->
            <a href="javascript:void(0)" 
               onclick="showImg('../../assets/uploads/<?= $file ?>')">
                Lihat Gambar
            </a>

        <?php elseif($ext == 'pdf'): ?>
            <!-- Kalau PDF -->
            <a href="../../assets/uploads/<?= $file ?>" target="_blank">
                Lihat PDF
            </a>

        <?php elseif(in_array($ext, ['doc','docx'])): ?>
            <!-- Kalau Word -->
            <a href="../../assets/uploads/<?= $file ?>">
                Download Word
            </a>

        <?php elseif(in_array($ext, ['xls','xlsx'])): ?>
            <!-- Kalau Excel -->
            <a href="../../assets/uploads/<?= $file ?>">
                Download Excel
            </a>
        <?php endif; ?>

        <?php
        // FORMAT TANGGAL
        $hari_en = date('l', strtotime($row['tanggal_tugas']));
        $hari_id = $hari_map[strtolower($hari_en)];
        $bulan_map = [
            'Jan'=>'Januari','Feb'=>'Februari','Mar'=>'Maret','Apr'=>'April',
            'May'=>'Mei','Jun'=>'Juni','Jul'=>'Juli','Aug'=>'Agustus',
            'Sep'=>'September','Oct'=>'Oktober','Nov'=>'November','Dec'=>'Desember'
        ];
        $bulan_en = date('M', strtotime($row['tanggal_tugas']));
        $bulan_id = $bulan_map[$bulan_en];
        ?>

        <!--  TANGGAL  -->
        <small>
            <?= ucfirst($hari_id) ?>, 
            <?= date('d', strtotime($row['tanggal_tugas'])) ?> 
            <?= $bulan_id ?> 
            <?= date('Y', strtotime($row['tanggal_tugas'])) ?>
        </small>

        <!--  AKSI -->
        <div style="margin-top:10px;">
            <!-- tombol edit -->
            <a href="#" onclick="openEditPopup(
                '<?= $row['id'] ?>',
                '<?= $row['title'] ?>',
                '<?= $row['description'] ?>',
                '<?= $row['status'] ?>',
                '<?= $row['attachment'] ?>'
            )">Edit</a>
            <span style="color:#9ca3af;">|</span>
            <!-- tombol hapus -->
            <a href="#" onclick="confirmHapus(<?= $row['id'] ?>)">
                Hapus
            </a>
        </div>
    </div>
<?php 
    endwhile; 
//  KALAU DATA KOSONG 
else: 
?>
    <div class="empty">
        <i class="bi bi-pencil"></i>
        <p>Belum ada tugas</p>
        <small>Segera tambahkan tugas baru kamu sekarang!</small>
    </div>
<?php endif; ?>
</div>

    <!--  DONE -->
<div class="column done">
    <!-- HEADER KOLOM -->
    <div class="column-header">
        <i class="bi bi-check-circle"></i>
        Done
    </div>

<?php
// Ambil tugas dengan status "done" milik user
// dan hanya untuk minggu ini
$done = mysqli_query($koneksi, "
    SELECT * FROM tugas 
    WHERE user_id='$user_id' 
    AND status='done'
    AND YEARWEEK(tanggal_tugas, 1) = YEARWEEK(CURDATE(), 1)
");
//  CEK ADA DATA 
if(mysqli_num_rows($done) > 0):
    // LOOPING DATA
    while($row = mysqli_fetch_assoc($done)):
?>

    <!--  CARD  -->
    <div class="card">
        <b><?= $row['title'] ?></b>

        <!-- DESKRIPSI -->
        <p><?= $row['description'] ?></p>

        <?php
        // ================= CEK FILE =================
        $file = $row['attachment'];
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        ?>

        <!-- ================= TAMPIL FILE ================= -->
        <?php if(in_array($ext, ['jpg','jpeg','png'])): ?>
            <!-- Kalau gambar -->
            <a href="javascript:void(0)" 
               onclick="showImg('../../assets/uploads/<?= $file ?>')">
                Lihat Gambar
            </a>

        <?php elseif($ext == 'pdf'): ?>
            <!-- Kalau PDF -->
            <a href="../../assets/uploads/<?= $file ?>" target="_blank">
                Lihat PDF
            </a>

        <?php elseif(in_array($ext, ['doc','docx'])): ?>
            <!-- Kalau Word -->
            <a href="../../assets/uploads/<?= $file ?>">
                Download Word
            </a>

        <?php elseif(in_array($ext, ['xls','xlsx'])): ?>
            <!-- Kalau Excel -->
            <a href="../../assets/uploads/<?= $file ?>">
                Download Excel
            </a>
        <?php endif; ?>


        <?php
        //  FORMAT TANGGAL 
        $hari_en = date('l', strtotime($row['tanggal_tugas']));
        $hari_id = $hari_map[strtolower($hari_en)];

        $bulan_map = [
            'Jan'=>'Januari','Feb'=>'Februari','Mar'=>'Maret','Apr'=>'April',
            'May'=>'Mei','Jun'=>'Juni','Jul'=>'Juli','Aug'=>'Agustus',
            'Sep'=>'September','Oct'=>'Oktober','Nov'=>'November','Dec'=>'Desember'
        ];

        $bulan_en = date('M', strtotime($row['tanggal_tugas']));
        $bulan_id = $bulan_map[$bulan_en];
        ?>

        <!--  TANGGAL  -->
        <small>
            <?= ucfirst($hari_id) ?>, 
            <?= date('d', strtotime($row['tanggal_tugas'])) ?> 
            <?= $bulan_id ?> 
            <?= date('Y', strtotime($row['tanggal_tugas'])) ?>
        </small>

        <!--  AKSI  -->
        <div style="margin-top:10px;">

            <!-- tombol edit -->
           <?php if($row['status'] != 'done'): ?>
    <a href="#" onclick="openEditPopup(
        '<?= $row['id'] ?>',
        '<?= $row['title'] ?>',
        '<?= $row['description'] ?>',
        '<?= $row['status'] ?>',
        '<?= $row['attachment'] ?>'
    )">Edit</a>
    <span style="color:#9ca3af;">|</span>
<?php endif; ?>

            <!-- tombol hapus -->
            <a href="#" onclick="confirmHapus(<?= $row['id'] ?>)">
                Hapus
            </a>
        </div>
    </div>

<?php 
    endwhile; 
//  KALAU KOSONG
else: 
?>

    <div class="empty">
        <i class="bi bi-pencil"></i>
        <p>Belum ada tugas</p>
        <small>Segera tambahkan tugas baru kamu sekarang!</small>
    </div>

<?php endif; ?>
</div>
</div>

 <!-- bukan jadwal piket -->
<?php else: ?>

<div class="status-modern" style="text-align:center; background:#f9fafb;">
    <i class="bi bi-info-circle" style="font-size:30px; color:#3b82f6;"></i>
    <h4 style="margin-top:10px;">Bukan hari piket kamu</h4>
    <p style="color:#6b7280;">
        Hari ini (<?= ucfirst($hari_ini) ?>) bukan jadwal piket kamu.<br>
        Jadwal piket kamu: <b><?= ucfirst($data['hari_piket']) ?></b>
    </p>
</div>

<?php endif; ?>

<?php if($is_hari_piket): ?>

<?php endif; ?>
</div>

<!-- bagian pop up edit -->
<div id="editPopup" class="popup">
  <div class="popup-content">
    <h3>Edit Tugas</h3>
    <form method="POST" action="edit_tugas.php" enctype="multipart/form-data">
      <input type="hidden" name="id" id="edit_id">

      <label>Nama Tugas</label>
      <input type="text" name="title" id="edit_title" required>

      <label>Deskripsi</label>
      <textarea name="description" id="edit_description" required></textarea>

      <label>Ganti File </label>
     <input type="file" name="file" id="edit_file">
     <small id="file_lama_text"></small>

      <label>Status</label>
      <select name="status" id="edit_status">
        <option value="open">Open</option>
        <option value="in_progress">In Progress</option>
        <option value="done">Done</option>
      </select>

      <div class="popup-buttons">
        <button type="submit" class="btn-save">Update</button>
        <button type="button" onclick="closeEditPopup()" class="btn-cancel">Batal</button>
     </div>
    </form>
  </div>
</div>
</div>

<!-- bagian img pop up -->
<div id="imgPopup" class="img-popup">
  <div class="img-popup-content">
    <img id="popupImg" src="" style="width:100%;">
   <button class="btn-close-img" onclick="closeImg()">Tutup</button>
  </div>
</div>


<?php if(isset($_SESSION['success'])): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '<?= $_SESSION['success'] ?>'
});
</script>
<?php unset($_SESSION['success']); endif; ?>

<script>
function openPopup(){
    document.getElementById("popup").style.display = "flex";
}

function closePopup(){
    document.getElementById("popup").style.display = "none";
}
function openEditPopup(id, title, description, status, file){
    document.getElementById("editPopup").style.display = "flex";

    document.getElementById("edit_id").value = id;
    document.getElementById("edit_title").value = title;
    document.getElementById("edit_description").value = description;
    document.getElementById("edit_status").value = status;
     document.getElementById("file_lama_text").innerHTML = 
        "File sekarang: " + file;
}

function closeEditPopup(){
    document.getElementById("editPopup").style.display = "none";
}

function confirmHapus(id){
    Swal.fire({
        title: 'Yakin hapus?',
        text: "Data tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location = "hapus.php?id=" + id;
        }
    });
}
function showImg(src){
  document.getElementById('imgPopup').style.display = 'flex';
  document.getElementById('popupImg').src = src;
}

function closeImg(){
  document.getElementById('imgPopup').style.display = 'none';
}
</script>
</body>
</html>