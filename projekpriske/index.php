<?php
include 'koneksi.php';
$query = mysqli_query($koneksi, "SELECT * FROM datamahasiswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        table {
            background-color: #FFB6D9;
        }
        th {
            background-color: #FF69B4;
            color: white;
        }
        td {
            background-color: #FFC0CB;
        }
    </style>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>NPM</th>
            <th>Nama</th>
            <th>No Telp</th>
            <th>Alamat</th>
        </tr>

        <?php while($data = mysqli_fetch_array($query)) : ?>
        <tr>
            <td><?php echo $data['Npm']; ?></td>
            <td><?php echo $data['Nama']; ?></td>
            <td><?php echo $data['NoTlpn']; ?></td>
            <td><?php echo $data['Alamat']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>