<?php
include_once('../connect.php');

if (isset($_GET['idTL'])) {
    $id = intval($_GET['idTL']);

    // (optional) lấy tên ảnh để xóa file trên disk
    $r = mysqli_query($connect, "SELECT icon FROM theloai WHERE idTL=$id");
    if ($row = mysqli_fetch_assoc($r)) {
        $icon = $row['icon'];
        if ($icon != '' && file_exists("../image/" . $icon)) {
            @unlink("../image/" . $icon);
        }
    }

    $sl = "DELETE FROM theloai WHERE idTL = $id";
    if (mysqli_query($connect, $sl)) {
        echo "<script>alert('Xoa thanh cong'); location.href='theloai.php';</script>";
    } else {
        echo "Lỗi: " . mysqli_error($connect);
    }
} else {
    echo "No idTL specified.";
}
?>
