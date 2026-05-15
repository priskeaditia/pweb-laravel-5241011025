<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <label>nama:</label><br>
        <input type="text" name="npm" require><br><br>

        <label>npm:</label><br>
        <input type="int" name="npm"required><br><br>

        <button type="sumit" nmae="simpan">Simpan</button>
</form>

<?php
// PROSES SIMPAN
if (isset($POST['simpan'])) {
    $nama = $_POST['nama'];
    $npm  = $_POST['npm']

    $query = "INSERT INTO mahasiswa (nama,npm) VALUES ('$nama','$npm')";
    mysqli_query(mysql:$koneksi, query: $query);
    
}
</body>
</html>