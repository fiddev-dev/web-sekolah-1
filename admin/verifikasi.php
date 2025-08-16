<?php
$koneksi = mysqli_connect("localhost", "root", "", "web_sekolah");
$id = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    echo "id tidak ada";
}

$sql = "SELECT * FROM guru_learning WHERE id='$id'";
$q1 = mysqli_query($koneksi, $sql);
if ($q1->num_rows > 0) {
    while ($r1 = mysqli_fetch_array($q1)) {
        $akun = $r1['akun'];
        $sandi = $r1['sandi'];
        $mapel = $r1['mapel'];

        $sql2 = "INSERT INTO guru_learning_veryfi (akun,sandi,mapel) VALUES('$akun','$sandi','$mapel')";
        $q2 = mysqli_query($koneksi, $sql2);
        if ($q2) {
            echo "akun berhasil di verifikasi";
            $sql3 = "DELETE FROM guru_learning WHERE id='$id'";
            $q3 = mysqli_query($koneksi, $sql3);
        } else {
            echo "data gagal di pindahkan";
        }
    }
} else {
}
