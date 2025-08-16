<?php
$koneksi = mysqli_connect("localhost", "root", "", "web_sekolah");
$id = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
} else {
    echo "id tidak ada";
}

$sql = "SELECT * FROM murid_learning WHERE id='$id'";
$q1 = mysqli_query($koneksi, $sql);
if ($q1->num_rows > 0) {
    while ($r1 = mysqli_fetch_array($q1)) {
        $id = $r1['id'];
        $nama = $r1['nama'];
        $kelas = $r1['kelas'];
        $jurusan = $r1['jurusan'];
        $nis = $r1['nis'];
        $sandi = $r1['sandi'];

        $sql2 = "INSERT INTO murid_learning_verify VALUES ('$id','$nama','$kelas','$jurusan','$nis','$sandi')";
        $q2 = mysqli_query($koneksi, $sql2);
        if ($q1) {
            echo "data berhasil di verifikasi";
            $sql3 = "DELETE FROM murid_learning WHERE id='$id'";
            $q3 = mysqli_query($koneksi, $sql3);
        } else {
            echo "data gagal di verifikasi";
        }
    }
}
