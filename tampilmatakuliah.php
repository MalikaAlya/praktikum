<?php
include "koneksi.php";
$query = "SELECT * FROM matakuliah ORDER BY semester ASC, kode_mk ASC";
$result = mysqli_query($koneksi, $query);
$query_sks = "SELECT SUM(sks) AS total_sks FROM matakuliah";
$result_sks = mysqli_query($koneksi, $query_sks);
$data_sks = mysqli_fetch_assoc($result_sks);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mata Kuliah</title>
    <style>
        table { border-collapse: collapse; width: 80%; }
        th,  td { border: 1px solid #333; padding: 6px; }
        th { background: #ddd; }
    </style>
</head>
<body>
    <h2>Daftar Mata Kuliah</h2>
    <table>
        <tr><th>No</th><th>Kode Mata Kuliah</th><th>Nama Mata Kuliah</th>
            <th>SKS</th><th>Semester</th><th>Jenis</th><th>Dosen Pengampu</th></tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($row["kode_mk"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["nama_mk"]) . "</td>";
            echo "<td>" . $row["sks"] . "</td>";
            echo "<td>" . $row["semester"] . "</td>";
            echo "<td>" . $row["jenis"] . "</td>";
            echo "<td>" . htmlspecialchars($row["dosen_pengampu"]) . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    <h3>Total SKS Seluruh Mata Kuliah: <?php echo $data_sks['total_sks']; ?> SKS </h3>
</body>
</html>