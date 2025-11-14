<?php
include 'koneksi.php';

$pesan = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    if (empty($nama_lengkap) || empty($username) || empty($password) || empty($konfirmasi_password)) {
        $pesan = "Semua kolom harus diisi.";
    } elseif ($password !== $konfirmasi_password) {
        $pesan = "Password dan Konfirmasi Password tidak cocok.";
    } else {
        $sql = "INSERT INTO users (username, password, nama_lengkap) VALUES (?, ?, ?)";
        
        if ($stmt = $koneksi->prepare($sql)) {
            $stmt->bind_param("sss", $username, $password, $nama_lengkap);
            
            if ($stmt->execute()) {
                header("location: login.php?status=register_success");
                exit();
            } else {
                if ($koneksi->errno == 1062) {
                    $pesan = "Username sudah digunakan. Silakan coba yang lain.";
                } else {
                    $pesan = "Terjadi kesalahan saat pendaftaran.";
                }
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Page</title>
</head>
<body>

    <h2>Register</h2>
    <p>Isi semua data dengan benar</p>

    <?php if (!empty($pesan)): ?>
        <p style="color: red;"><?php echo $pesan; ?></p>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <div>
            <label for="nama_lengkap">Nama Lengkap</label><br>
            <input type="text" id="nama_lengkap" name="nama_lengkap" required>
        </div>
        <br>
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
        <div>
            <label for="konfirmasi_password">Konfirmasi Password</label><br>
            <input type="password" id="konfirmasi_password" name="konfirmasi_password" required>
        </div>
        <br>
        <div>
            <button type="submit">Register</button>
            <a href="login.php"><button type="button">Kembali</button></a>
        </div>
    </form>
    
    <p>
        Sudah punya akun? <a href="login.php">Login di sini</a>
    </p>

    <p>
        <img src="film.jpg" alt="Roll Film Bioskop" style="max-width:300px;">
    </p>

</body>
</html>