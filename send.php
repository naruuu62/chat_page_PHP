<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$Nama = $_POST['Nama'];
date_default_timezone_set('asia/jakarta');
$Waktu = date("H:i");
$Chat = $_POST['Chat'];

$tampil = "<span style='color: #999;'><b>[$Waktu]<b></span>" . "<span style='color:#075E54'> <b>$Nama</b></span>"
. ": " . "<span style='color:#111;'>$Chat</span><br>\n";

header("Location: index.php");
file_put_contents("chat.txt", $tampil, FILE_APPEND);
} else {
    header("Location: index.php");
    exit();
}

?>

