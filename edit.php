<?php
include 'koneksi.php';

$message = '';
$message_type = '';

// Get student data
$id = $_GET['id'];
$query = "SELECT * FROM students WHERE id = $id";
$result = mysqli_query($koneksi, $query);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    die("Data siswa tidak ditemukan");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $jekel = mysqli_real_escape_string($koneksi, $_POST['jekel']);
    $tanggal_lahir = mysqli_real_escape_string($koneksi, $_POST['tanggal_lahir']);
    
    $query = "UPDATE students SET nama='$nama', jekel='$jekel', tanggal_lahir='$tanggal_lahir' WHERE id=$id";
    
    if (mysqli_query($koneksi, $query)) {
        $message = "Data siswa berhasil diupdate";
        $message_type = "success";
        header("Location: index.php?message=" . urlencode($message) . "&message_type=" . urlencode($message_type));
        exit();
    } else {
        $message = "Error: " . mysqli_error($koneksi);
        $message_type = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Data Siswa</h1>
            <a href="index.php" class="btn btn-primary">Kembali</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nama">Nama Siswa</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($student['nama']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <div class="gender-options">
                    <label>
                        <input type="radio" name="jekel" value="L" <?php echo $student['jekel'] == 'L' ? 'checked' : ''; ?> required> Laki-laki
                    </label>
                    <label>
                        <input type="radio" name="jekel" value="P" <?php echo $student['jekel'] == 'P' ? 'checked' : ''; ?>> Perempuan
                    </label>
                </div>
            </div>
            
            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo $student['tanggal_lahir']; ?>" required>
            </div>
            
            <button type="submit" class="btn btn-success">Update</button>
            <a href="index.php" class="btn btn-primary">Batal</a>
        </form>
    </div>
</body>
</html>

<?php mysqli_close($koneksi); ?>
