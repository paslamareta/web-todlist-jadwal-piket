<?php
include 'config/koneksi.php';

// flag untuk status register
$success = false;
$error = false;

// PROSES REGISTER
if (isset($_POST['register'])) {

    // ambil input dari form
    $username = mysqli_real_escape_string($koneksi, $_POST['username']); 
    $password = md5($_POST['password']); // encrypt password (MD5 - masih dipakai di kode ini)
    $role_id = 2; // default role = user biasa (bukan admin)

    // cek apakah username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");

    // kalau username sudah dipakai
    if (mysqli_num_rows($cek) > 0) {
        $error = true;
    } 
    // kalau username belum ada
    else {
        // simpan user baru ke database
        mysqli_query($koneksi, 
            "INSERT INTO users (username, password, role_id) 
             VALUES ('$username','$password','$role_id')"
        );

        $success = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- SweetAlert popup -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- icon font awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<div class="login-container">
    <!-- HEADER REGISTER -->
    <div class="login-header">
        <div class="logo">
            <i class="fa-solid fa-clipboard-list"></i>
        </div>
        <h2>Jadwal Piket</h2>
        <h3>Daftar Akun Baru</h3>
    </div>

    <!-- POPUP ERROR  -->
    <?php if ($error) { ?>
    <script>
    Swal.fire({
        icon: 'error',
        title: 'Oops...',
        text: 'Gagal membuat akun!',
    });
    </script>
    <?php } ?>

    <!-- POPUP SUCCESS (register berhasil) -->
    <?php if ($success) { ?>
    <script>
    Swal.fire({
        icon: 'success',
        title: 'Akun berhasil dibuat!',
        confirmButtonText: 'Masuk'
    }).then(() => {
        // redirect ke login setelah klik OK
        window.location = 'login.php';
    });
    </script>
    <?php } ?>

    <!-- FORM REGISTER -->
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

            <!-- toggle show/hide password -->
            <span class="toggle-password">
                <i class="fa-solid fa-eye-slash"></i>
            </span>
        </div>

        <!-- tombol daftar -->
        <button type="submit" name="register" class="btn-login">
            Daftar
        </button>
    </form>


    <!-- link ke login -->
    <p class="register-text">
        Sudah punya akun? <a href="login.php">Masuk</a>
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