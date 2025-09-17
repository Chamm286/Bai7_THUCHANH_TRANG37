<?php
$host     = "localhost";   
$user     = "root";       
$password = "";          
$dbname   = "tintuc";      
$port     = 3307;       

$connect = mysqli_connect($host, $user, $password, $dbname, $port);

if (!$connect) {
    die("Kết nối thất bại: " . mysqli_connect_error());
} else {
    echo "Kết nối thành công tới database <b>$dbname</b> trên cổng <b>$port</b>";
}

mysqli_set_charset($connect, 'utf8');
?>
