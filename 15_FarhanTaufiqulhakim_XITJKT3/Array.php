<?php
$Array1 = array("Arman", "Bayu", "Feri");
echo "Array awal ialah: <br/>";
for ($i = 0; $i < count($Array1); $i++) {
    echo " - ", $Array1[$i], "<br/>";
}

echo "<br/>Setelah ditambahkan \"Herni,Gita & Dewi \" 
    menggunakan fungsi array_push():<br/>";
array_push($Array1, "Herni", "Gita", "Dewi"); // Menambahkan elemen ke dalam array
for ($i = 0; $i < count($Array1); $i++) {
    echo "data ke-", $i, ":", $Array1[$i], "<br/>";
}

echo "<br/>Setelah bagian awal array dihapus menggunakan fungsi array_shift():<br/>";
array_shift($Array1); // Menghapus elemen pertama dari array
for ($i = 0; $i < count($Array1); $i++) {
    echo "Data ke-", $i, ":", $Array1[$i], "<br/>";
}

echo "<br/>Dan setelah isi array diurutkan menggunakan fungsi sort():<br/>";
sort($Array1); // Mengurutkan array
for ($i = 0; $i < count($Array1); $i++) {
    echo "Data ke-", $i, ":", $Array1[$i], "<br/>";
}
?>