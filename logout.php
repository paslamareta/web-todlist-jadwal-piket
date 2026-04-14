<?php
session_start();

// hapus semua data session user
$_SESSION = [];        // kosongkan semua isi session
session_unset();       // hapus semua variabel session
session_destroy();     // hancurkan session biar user benar-benar logout

// setting cache browser
// header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0"); // jangan simpan cache
// header("Pragma: no-cache");                                              // support browser lama
// header("Expires: 0");                                                    // langsung kadaluarsa

// redirect ke halaman login
header("Location: login.php");
exit;