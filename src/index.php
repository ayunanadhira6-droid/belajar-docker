
<?php
$host = getenv('DB_HOST');
$port = getenv('DB_PORT');
$db   = getenv('DB_NAME');
$user = getenv('DB_USER');
$pass = getenv('DB_PASSWORD');

try {
    $koneksi = new PDO(
        "pgsql:host=$host;port=$port;dbname=$db",
        $user,
        $pass
    );

    $koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $koneksi->exec("
        CREATE TABLE IF NOT EXISTS siswa (
            id SERIAL PRIMARY KEY,
            nama VARCHAR(100) NOT NULL
        )
    ");

    $pesan = "";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nama = $_POST['nama'];

        $sql = "INSERT INTO siswa (nama) VALUES (:nama)";
        $stmt = $koneksi->prepare($sql);
        $stmt->execute(['nama' => $nama]);

        $pesan = "Data berhasil disimpan!";
    }

    $data = $koneksi->query("SELECT * FROM siswa ORDER BY id DESC")
                    ->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Koneksi database gagal: " . htmlspecialchars($e->getMessage()));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Data Siswa</title>
</head>
<body>

    <h2>Input Data Siswa</h2>

    <form method="POST">
        <input type="text" name="nama" placeholder="Masukkan nama" required>
        <button type="submit">Simpan</button>
    </form>

    <p><?= htmlspecialchars($pesan) ?></p>

    <h3>Data Siswa</h3>

    <?php foreach ($data as $siswa): ?>
        <p>
            <?= $siswa['id'] ?> -
            <?= htmlspecialchars($siswa['nama']) ?>
        </p>
    <?php endforeach; ?>

</body>
</html>