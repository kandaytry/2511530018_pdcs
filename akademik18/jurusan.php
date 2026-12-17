<?php
$hasil = "";
if (isset($_POST['submit'])) {
    $nama_mhs = htmlspecialchars($_POST['nama']);
    $jurusan_pilihan = htmlspecialchars($_POST['jurusan']);
    $hasil = "Data tersimpan: <strong>$nama_mhs</strong> memilih jurusan <strong>$jurusan_pilihan</strong>.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pilih Jurusan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; line-height: 1.6; }
        form { max-width: 400px; padding: 15px; border: 1px solid #ccc; border-radius: 5px; }
        input, select, button { width: 100%; padding: 8px; margin-top: 5px; margin-bottom: 12px; box-sizing: border-box; }
        .pesan { padding: 10px; background: #e7f7e7; border: 1px solid #b2dfb2; max-width: 400px; margin-bottom: 15px; }
    </style>
</head>
<body>

    <h2>Form Pilih Jurusan</h2>
    <?php if ($hasil) : ?>
        <div class="pesan"><?= $hasil; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Nama Mahasiswa:</label>
        <input type="text" name="nama" placeholder="Masukkan nama" required>

        <label>Pilih Jurusan:</label>
        <select name="jurusan" required>
            <option value="">-- Pilih Jurusan --</option>
            <option value="Teknik Informatika">Teknik Informatika</option>
            <option value="Bisnis Digital">Bisnis Digital</option>
            <option value="Sistem Informasi">Sistem Informasi</option>
        </select>

        <button type="submit" name="submit">Simpan Pilihan</button>
    </form>

</body>
</html>