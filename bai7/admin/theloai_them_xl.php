<?php
include_once('../connect.php');

$icon = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $icon = basename($_FILES['image']['name']);
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "../image/" . $icon);
}

$theloai = isset($_POST['TenTL']) ? mysqli_real_escape_string($connect, $_POST['TenTL']) : '';
$thutu = isset($_POST['ThuTu']) ? intval($_POST['ThuTu']) : 0;
$an = isset($_POST['AnHien']) ? intval($_POST['AnHien']) : 1;

$sl = "INSERT INTO theloai (TenTL,ThuTu,AnHien,icon) VALUES ('$theloai','$thutu','$an','$icon')";
if (mysqli_query($connect, $sl)) {
    echo "<script>alert('Them thanh cong'); location.href='theloai.php';</script>";
} else {
    echo "Lỗi: " . mysqli_error($connect);
}
?>

