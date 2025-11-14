<?php
include 'koneksi.php';

if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("location: index.php");
    exit;
}

$login_status = '';

if (isset($_GET['status'])) {
    if ($_GET['status'] == 'register_success') {
        $login_status = "Pendaftaran berhasil! Silakan Login.";
    } elseif ($_GET['status'] == 'belum_login') {
        $login_status = "Belum login. Silakan Login terlebih dahulu.";
    } elseif ($_GET['status'] == 'logout_sukses') {
        $login_status = "Logout Berhasil.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT id_user, username, password, nama_lengkap FROM users WHERE username = ?";
    
    if ($stmt = $koneksi->prepare($sql)) {
        $stmt->bind_param("s", $username);
        
        if ($stmt->execute()) {
            $stmt->store_result();
            
            if ($stmt->num_rows == 1) {
                $stmt->bind_result($id_user, $username_db, $password_db, $nama_lengkap);
                if ($stmt->fetch()) {
                    if ($password === $password_db) {
                        $_SESSION['loggedin'] = true;
                        $_SESSION['id_user'] = $id_user;
                        $_SESSION['username'] = $username_db;
                        $_SESSION['nama_lengkap'] = $nama_lengkap;
                        header("location: index.php");
                        exit;
                    } else {
                        $login_status = "Login gagal: Kredensial salah";
                    }
                }
            } else {
                $login_status = "Login gagal: Kredensial salah";
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
</head>
<body>

    <h2>Login</h2>
    <p>Masukkan username dan password</p>

    <?php if (!empty($login_status)): ?>
        <p style="color: red;"><?php echo $login_status; ?></p>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div>
            <label for="username">Username</label><br>
            <input type="text" id="username" name="username" required>
        </div>
        <br>
        <div>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password" required>
        </div>
        <br>
        <button type="submit">Login</button>
    </form>
    
    <p>
        Belum punya akun? <a href="register.php">Daftar di sini</a>.<br>
        Default: **admin** / **admin**
    </p>
    
    <p>
        <img src="film.jpg" alt="Roll Film Bioskop" style="max-width:300px;">
    </p>

</body>
</html>