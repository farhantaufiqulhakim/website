<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<!-- BIODATA -->
    <form id = "from_text" name="from_text" method="POST"
    action="fromtext.php">
    <p>NIS <input type="text" name="nim" id="nim"</p>
    <p>Nama <input type="text"name="nama" id="nama"</p>
<!-- GAME YG DISUKAI -->
    <p>Pilih game yang kamu sukai</p>
    <input type="checkbox" name="game1" value="Destiny 2">Destiny 2 <br>
    <input type="checkbox" name="game2" value="Counter-Strike">Counter-Strike<br>
    <input type="checkbox" name="game3" value="Free Fire">Free Fire<br><br>
<!-- JURUSAN YG DI SUKAI -->
    <select name ="Favorit">
        <option value="TJKT">TJKT</option>
        <option value="OTO">OTO</option>
        <option value="TITL">TITL</option>
        <option value="TOI">TOI</option>
        <option value="BCPF">BCPF</option>
        <option value="KA">KA</option>
        <option value="DKV">DKV</option>
        <option value="LAS">LAS</option>
        <option value="MESIN">MESIN</option>
    </select><br><br>

    <textarea name="komen"></textarea><br>
    <p></p>
    <p><input type="submit" name="Button" id="Button" value="tampil"</p><br>
</form>
</body>
</html>