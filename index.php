<?php
include 'koneksi.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php?status=belum_login"); 
    exit;
}

$nama_pengguna = $_SESSION['nama_lengkap'];

$sql_film = "SELECT id_film, judul_film, sutradara, harga_tiket FROM film";
$result_film = $koneksi->query($sql_film);

$total_harga = 0;

function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Film Bioskop</title>
</head>
<body>

    <h1 style="background-color: #212529; color: white; padding: 10px;">Manajemen Film Bioskop</h1>
    <p>Selamat datang, **<?php echo htmlspecialchars($nama_pengguna); ?>** | <a href="logout.php">Logout</a></p>

    <hr>

    <a href="tambah_film.php" style="padding: 8px 15px; background-color: green; color: white; text-decoration: none;">Tambah Film</a>
    <br><br>

    <table border="1" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background-color: #343a40; color: white;">
                <th>ID</th>
                <th>Judul Film</th>
                <th>Sutradara</th>
                <th>Harga Tiket</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result_film->num_rows > 0) {
                while($row = $result_film->fetch_assoc()) {
                    $total_harga += $row['harga_tiket'];
                    echo "<tr>";
                    echo "<td>" . $row['id_film'] . "</td>";
                    echo "<td>" . htmlspecialchars($row['judul_film']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['sutradara']) . "</td>";
                    echo "<td>" . format_rupiah($row['harga_tiket']) . "</td>";
                    echo "<td>";
                    echo "<a href='edit_film.php?id=" . $row['id_film'] . "'>Edit</a> | "; 
                    echo "<a href='hapus_film.php?id=" . $row['id_film'] . "' style='color: red;'>Hapus</a>"; 
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align: center;'>Belum ada film yang ditambahkan.</td></tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align: right; font-weight: bold;">Total Harga Tiket</td>
                <td style="font-weight: bold; background-color: #e9ecef;"><?php echo format_rupiah($total_harga); ?></td>
                <td></td>
            </tr>
        </tfoot>
    </table>

</body>
</html>