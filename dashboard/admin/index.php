<?php
session_start();
include "../../config/koneksi.php";

// set timezone biar sesuai Indonesia
date_default_timezone_set('Asia/Jakarta');

// PROTEKSI HALAMAN (HANYA ADMIN)
if ($_SESSION['role_id'] != 1) {
  header("Location: ../../login.php");
  exit;
}

// HITUNG TOTAL USER (SISWA)
$total = mysqli_num_rows(
  mysqli_query($koneksi, "SELECT * FROM users WHERE role_id=2")
);

// HITUNG TOTAL SEMUA TUGAS
$total_task = mysqli_num_rows(
  mysqli_query($koneksi, "SELECT * FROM tugas")
);

// HITUNG JUMLAH ADMIN
$admin_aktif = mysqli_num_rows(
  mysqli_query($koneksi, "SELECT * FROM users WHERE role_id=1")
);

// HITUNG STATUS TUGAS
$open = mysqli_num_rows(
  mysqli_query($koneksi, "SELECT * FROM tugas WHERE status='open'")
);

$in_progress = mysqli_num_rows(
  mysqli_query($koneksi, "SELECT * FROM tugas WHERE status='in_progress'")
);

$done = mysqli_num_rows(
  mysqli_query($koneksi, "SELECT * FROM tugas WHERE status='done'")
);

// AMBIL HARI SEKARANG (SERVER)
$hari_sekarang = date('l');

// KONVERSI HARI KE INDONESIA
$hari_map = [
  'Monday'=>'Senin',
  'Tuesday'=>'Selasa',
  'Wednesday'=>'Rabu',
  'Thursday'=>'Kamis',
  'Friday'=>'Jumat',
  'Saturday'=>'Sabtu',
  'Sunday'=>'Minggu'
];

// KONVERSI BULAN KE INDONESIA
$bulan_map = [
 'Jan'=>'Januari','Feb'=>'Februari','Mar'=>'Maret','Apr'=>'April',
 'May'=>'Mei','Jun'=>'Juni','Jul'=>'Juli','Aug'=>'Agustus',
 'Sep'=>'September','Oct'=>'Oktober','Nov'=>'November','Dec'=>'Desember'
];

// HASIL HARI SEKARANG (INDONESIA)
$hari_ini = $hari_map[$hari_sekarang];

// HITUNG JUMLAH SISWA YANG PIKET HARI INI
$piket_hari_ini = mysqli_num_rows(
  mysqli_query($koneksi,
    "SELECT * FROM users 
     WHERE hari_piket='$hari_ini' 
     AND role_id=2"
  )
);

// AMBIL FILTER DARI URL (GET)
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';

// QUERY DATA TUGAS + JOIN USERS
if($filter){

  $filter_en = array_search($filter, $hari_map);

  $data = mysqli_query($koneksi, "
    SELECT tugas.*, 
           users.id as user_id, 
           users.username, 
           users.hari_piket as user_hari
    FROM tugas
    JOIN users ON tugas.user_id = users.id
    WHERE DAYNAME(tugas.tanggal_tugas)='$filter_en'
    AND YEARWEEK(tugas.tanggal_tugas, 1) = YEARWEEK(CURDATE(), 1)
    ORDER BY tugas.id DESC
  ");

}else{

  // kalau tidak pakai filter (ambil semua minggu ini)
  $data = mysqli_query($koneksi, "
    SELECT tugas.*, 
           users.id as user_id, 
           users.username, 
           users.hari_piket as user_hari
    FROM tugas
    JOIN users ON tugas.user_id = users.id
    WHERE YEARWEEK(tugas.tanggal_tugas, 1) = YEARWEEK(CURDATE(), 1)
    ORDER BY tugas.id DESC
  ");
}

// NOTIFIKASI USER BELUM DI-ASSIGN
$notif = mysqli_num_rows(
  mysqli_query($koneksi, 
    "SELECT * FROM users 
     WHERE role_id=2 
     AND status_assign='belum'"
  )
);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
   <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="../../assets/css/admin.css">
  <!-- ?v=1 -->
</head>
<body>

<!-- HEADER DASHBOARD ADMIN -->
<div class="header">
  <div class="header-inner">
    <!-- WRAPPER HEADER ADMIN -->
    <div class="header-admin">
      <!-- BAGIAN KIRI HEADER -->
      <div class="left">
        <!-- ICON DASHBOARD -->
        <div class="icon-box">
          <i class="bi bi-people"></i>
        </div>
        <!-- JUDUL HALAMAN -->
        <div>
          <h2>Dashboard Pengelola</h2>
        </div>
      </div>

      <!-- BAGIAN KANAN HEADER -->
      <!-- Berisi tombol aksi admin -->
      <div class="actions">
        <!-- TOMBOL ASSIGN JADWAL -->
        <button class="btn-add" onclick="openAssignModal()">
          <!-- icon tombol -->
          <i class="bi bi-plus-lg"></i> Assign Jadwal
          <!-- BADGE NOTIFIKASI -->
          <?php if($notif > 0): ?>
            <span class="badge"><?= $notif ?></span>
          <?php endif; ?>
        </button>

        <!-- INFO USER ADMIN YANG LOGIN -->
        <div class="user-info">
          <i class="bi bi-person"></i>
          Halo, <?= $_SESSION['username']; ?>
        </div>

        <!-- TOMBOL LOGOUT -->
        <a href="../../logout.php" class="logout">
          Keluar
        </a>
      </div>

    </div>
  </div>
</div>

<!-- BAGIAN STATISTIK DASHBOARD -->
<div class="stats">
  <!-- Menampilkan jumlah siswa (role_id = 2) -->
  <div class="card total">
    <div class="card-top">
      <i class="bi bi-people"></i>
      <span>Total Siswa</span>
    </div>
    <!-- ambil dari variabel PHP $total -->
    <h3><?= $total ?></h3>
  </div>

  <!-- Menampilkan jumlah siswa yang piket hari ini -->
  <div class="card piket">
    <div class="card-top">
      <i class="bi bi-calendar-event"></i>
      <span>Piket Hari Ini</span>
    </div>
    <!-- ambil dari variabel PHP $piket_hari_ini -->
    <h3><?= $piket_hari_ini ?></h3>
  </div>

  <!-- Menampilkan total semua tugas -->
  <div class="card total-task">
    <div class="card-top">
      <i class="bi bi-list-task"></i>
      <span>Total Task</span>
    </div>
    <!-- ambil dari variabel PHP $total_task -->
    <h3><?= $total_task ?></h3>
  </div>

  <!-- Menampilkan jumlah admin -->
  <div class="card admin">
    <div class="card-top">
      <i class="bi bi-person-badge"></i>
      <span>Admin Aktif</span>
    </div>
    <!-- ambil dari variabel PHP $admin_aktif -->
    <h3><?= $admin_aktif ?></h3>
  </div>
</div>

<div class="content-wrapper">

 <div class="task-list">

  <!-- HEADER ATAS -->
  <div class="task-header">
    <h3>Semua Siswa</h3>

    <form method="GET">
      <select name="filter" onchange="this.form.submit()">
        <option value="">Semua Hari</option>
        <option value="Senin" <?= $filter=='Senin'?'selected':'' ?>>Senin</option>
        <option value="Selasa" <?= $filter=='Selasa'?'selected':'' ?>>Selasa</option>
        <option value="Rabu" <?= $filter=='Rabu'?'selected':'' ?>>Rabu</option>
        <option value="Kamis" <?= $filter=='Kamis'?'selected':'' ?>>Kamis</option>
        <option value="Jumat" <?= $filter=='Jumat'?'selected':'' ?>>Jumat</option>
      </select>
    </form>
  </div>

  <!-- INI YANG KAMU KURANG -->
 <div class="task-box">

  <div class="task-box-header">
    <h4>Task List</h4>

    <div class="task-status">
      <span>Open: <?= $open ?></span>
      <span>In Progress: <?= $in_progress ?></span>
      <span>Done: <?= $done ?></span>
    </div>
  </div>

</div>

    <!-- TABLE -->
    <div class="table-wrapper">
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>User</th>
        <th>Title</th>
        <th>Deskripsi</th>
        <th>Status</th>
        <th>Hari</th>
        <th>Attachment</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>

    <?php while($s = mysqli_fetch_assoc($data)) : ?>

      <tr>
        <td><?= $s['id'] ?></td> 
        <td><?= $s['username'] ?></td> 
        <td><?= $s['title'] ?></td>
        <td><?= $s['description'] ?></td>

    <td>
      <span class="status <?= $s['status'] ?>">
      <?= ucfirst(str_replace('_',' ',$s['status'])) ?>
      </span>
    </td>

  <?php
    $hari_en = date('l', strtotime($s['tanggal_tugas']));
    $hari_id = $hari_map[$hari_en];
    $bulan_en = date('M', strtotime($s['tanggal_tugas']));
    $bulan_id = $bulan_map[$bulan_en];
    ?>
   <td>
    <?= $hari_id ?>, <?= date('d', strtotime($s['tanggal_tugas'])) ?> <?= $bulan_id ?> <?= date('Y', strtotime($s['tanggal_tugas'])) ?>
   </td>

    <td>
     <?php if(!empty($s['attachment'])): ?>

     <?php
      $file = $s['attachment'];
      $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));?>

    <?php if(in_array($ext, ['jpg','jpeg','png'])): ?>
       <a href="javascript:void(0)" 
       onclick="showImg('../../assets/uploads/<?= $file ?>')">
        Lihat Gambar
       </a>
    <?php else: ?>
       <a href="../../assets/uploads/<?= $file ?>" target="_blank">
        Lihat File
       </a>
    <?php endif; ?>

    <?php else: ?>
       -
    <?php endif; ?>
</td>

        <!-- AKSI -->
     <td>
       <div class="action-group">
       <button class="btn-edit" onclick="openEditModal(
          '<?= $s['user_id'] ?>',
          '<?= $s['username'] ?>',
          '<?= $s['user_hari'] ?>'
        )">Edit</button>
      <span style="color:#9ca3af;">|</span>
        <a class="btn-delete" href="#" onclick="confirmHapus(<?= $s['id'] ?>)">Hapus</a>
          </div>
     </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
    </div>

<?php
// AMBIL DATA SEMUA USER
$user_list = mysqli_query($koneksi, "SELECT * FROM users");
?>

<!-- LIST USER -->
<div class="user-list">
  <h3>User List</h3>
  <!-- TABLE USER -->
  <table border="1" cellpadding="10">
    <!-- HEADER TABLE -->
    <tr>
      <th>ID</th>
      <th>Username</th>
      <th>Role</th>
    </tr>

    <!-- LOOP DATA USER -->
    <?php while($u = mysqli_fetch_assoc($user_list)) : ?>
    <tr>
      <td><?= $u['id'] ?></td>
      <td><?= $u['username'] ?></td>
      <td>
      <?php
      // cek role: 1 = admin, selain itu = user
      $role_name = ($u['role_id'] == 1) ? 'admin' : 'user';
      ?>
      <!-- tampilkan role + class untuk styling -->
      <span class="role <?= $role_name ?>">
        <?= $role_name ?>
      </span>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>
    </div>

<!-- MODAL EDIT USER -->
<div id="modalEdit" class="modal">
  <div class="modal-content">
    <h3>Edit Data</h3>
    <!-- FORM EDIT USER -->
    <form action="../../process/update.php" method="POST">
      <!-- ID (hidden, tidak terlihat user) -->
      <input type="hidden" name="id" id="edit_id">
      <!-- INPUT NAMA -->
      <label>Nama</label>
      <input type="text" name="username" id="edit_nama">

      <!-- PILIH HARI PIKET -->
      <label>Hari Piket</label>
      <select name="hari_piket" id="edit_hari">
        <option>Senin</option>
        <option>Selasa</option>
        <option>Rabu</option>
        <option>Kamis</option>
        <option>Jumat</option>
      </select>

      <!-- TOMBOL AKSI -->
      <div class="modal-actions">
        <!-- simpan perubahan -->
        <button type="submit" class="btn-save">Simpan</button>
        <!-- batal (tutup modal) -->
        <button type="button" class="btn-cancel" onclick="closeModal()">
          Batal
        </button>
    </div>
    </form>
  </div>
</div>

<!-- MODAL ASSIGN JADWAL -->
<div id="modalAssign" class="modal">
  <div class="modal-content" style="width: 350px;">
    <!-- include file assign.php -->
    <!-- isinya biasanya form assign jadwal -->
    <?php include 'assign.php'; ?>
  </div>
</div>

<!-- POPUP UNTUK MELIHAT GAMBAR -->
<div id="imgPopup" class="img-popup">
  <div class="img-popup-content">
    <!-- gambar akan diisi via JavaScript -->
    <img id="popupImg" src="" style="width:100%;">
    <!-- tombol tutup -->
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
<?php 
unset($_SESSION['success']);
endif; 
?>

<?php if(isset($_SESSION['error'])): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: '<?= $_SESSION['error'] ?>'
});
</script>
<?php 
unset($_SESSION['error']);
endif; 
?>
<script>
function openEditModal(id, nama, hari) {
  document.getElementById('modalEdit').style.display = 'flex';
  document.getElementById('edit_id').value = id;
  document.getElementById('edit_nama').value = nama;
  document.getElementById('edit_hari').value = hari;
}

function closeModal() {
  document.getElementById('modalEdit').style.display = 'none';
}
function confirmHapus(id) {
  Swal.fire({
    icon: 'warning',
    title: 'Yakin mau hapus?',
    text: 'Data akan dihapus permanen!',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Hapus',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = "../../process/hapus.php?id=" + id;
    }
  });
}

function openAssignModal() {
  document.getElementById('modalAssign').style.display = 'flex';
}

function closeAssignModal() {
  document.getElementById('modalAssign').style.display = 'none';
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