<?php
session_start();
include 'config/koneksi.php';

// flag buat cek apakah user belum punya jadwal
$belum_jadwal = false;

// PROSES LOGIN
if (isset($_POST['login'])) {

    // ambil input dari form login
    $username = mysqli_real_escape_string($koneksi, $_POST['username']); 
    $password = md5($_POST['password']);

    // cek data user di database
    $query = mysqli_query($koneksi, 
        "SELECT * FROM users 
         WHERE username='$username' 
         AND password='$password'"
    );

    // ambil hasil query
    $data = mysqli_fetch_assoc($query);

    // kalau user ditemukan
    if ($data) {

        // cek khusus untuk role siswa
        if($data['role_id'] == 2){

            // kalau belum di-assign jadwal
            if($data['status_assign'] != 'sudah'){
                $belum_jadwal = true;
            }
        }

        // simpan data user ke session 
        $_SESSION['user_id'] = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role_id'] = $data['role_id'];

        // kontrol redirect setelah login
        if($belum_jadwal){
            // kalau belum punya jadwal, jangan masuk dashboard
        } else {
            // kalau sudah punya jadwal
            if ($data['role_id'] == 1) {
                // admin
                header("Location: dashboard/admin/index.php");
            } else {
                // siswa / user biasa
                header("Location: dashboard/siswa/index.php");
            }

            exit;
        }

    } else {
        // kalau username/password salah
        $error = "Username atau password salah";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Piket</title>

    <!-- CSS utama -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- icon font awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- SweetAlert untuk popup -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<?php if ($belum_jadwal) { ?>
<script>
// popup kalau user belum punya jadwal
Swal.fire({
    icon: 'info',
    title: 'Belum ada jadwal',
    text: 'Silakan tunggu admin menentukan jadwal piket kamu'
}).then(() => {
    // reload balik ke login
    window.location='login.php';
});
</script>
<?php } ?>

<div class="login-container">
    <!-- HEADER LOGIN -->
    <div class="login-header">
        <div class="logo">
            <i class="fa-solid fa-clipboard-list"></i>
        </div>
        <h2>Jadwal Piket</h2>
        <h3>Masuk ke Akun</h3>
    </div>

    <!-- ERROR LOGIN (salah password) -->
         <?php if (isset($error)) { ?>
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal Login',
        text: 'Username atau password salah'
    });
    </script>
    <?php } ?>

    <!-- FORM LOGIN -->
    <form method="post" class="login-form">

        <!-- input username -->
        <div class="input-group">
            <i class="fa-regular fa-user"></i>
            <input type="text" name="username" placeholder="Masukkan username" required>
        </div>

        <!-- input password -->
        <div class="input-group">
            <i class="fa-solid fa-lock"></i>
            <input type="password" name="password" id="password" placeholder="Masukkan password" required>

            <!-- tombol show/hide password -->
            <span class="toggle-password">
                <i class="fa-solid fa-eye-slash"></i>
            </span>
        </div>

        <!-- tombol login -->
        <button type="submit" name="login" class="btn-login">Masuk</button>
    </form>

    <!-- LINK REGISTER -->
    <p class="register-text">
        Belum punya akun? <a href="register.php">Daftar</a>
    </p>

</div>


<!-- SCRIPT SHOW/HIDE PASSWORD -->
<script>
const toggle = document.querySelector(".toggle-password i");
const password = document.getElementById("password");

toggle.parentElement.addEventListener("click", function () {
    if (password.type === "password") {
        password.type = "text";
        toggle.classList.remove("fa-eye-slash");
        toggle.classList.add("fa-eye");
    } else {
        password.type = "password";
        toggle.classList.remove("fa-eye");
        toggle.classList.add("fa-eye-slash");
    }
});
</script>

</body>
</html>