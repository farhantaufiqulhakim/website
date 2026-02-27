<?php
// biodata
$nim = $_POST["nim"];
$nama = $_POST["nama"];
        
echo "NIM: $nim <br>";
echo "Nama: $nama <br><br>";

// game yang disukai
echo "Hobi Anda Adalah :<br>";
if (isset($_POST["game1"])) {
    echo "-" . $_POST['game1'] . "<br>";
}
if (isset($_POST["game2"])) {
    echo "-" . $_POST['game2'] . "<br>";
}
if (isset($_POST["game3"])) {
    echo "-" . $_POST['game3'] . "<br>";
}
echo "<br>"; // Space tambahan setelah list game

// jurusan yang disukai
$Jurusan = $_POST['Favorit'];
echo "Jurusan yang anda sukai ialah: $Jurusan <br><br>";

// komentar
$komentar = $_POST['komen'];
echo "Komentar tentang sekolah : <br>";
echo "$komentar <br><br>";
?>