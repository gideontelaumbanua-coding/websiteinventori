<?php
// 1. Memulai session agar PHP tahu session mana yang akan dihancurkan
session_start();

// 2. Menghapus semua variabel session yang terdaftar
$_SESSION = array();

// 3. Menghapus cookie session di browser (Opsional tapi sangat disarankan demi keamanan)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Menghancurkan session secara total di server
session_destroy();

// 5. Melempar user kembali ke halaman login
header("location:login.php");
exit();
?>