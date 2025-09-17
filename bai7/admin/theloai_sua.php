<?php
include_once('../connect.php');

if (!isset($_GET['idTL'])) {
    echo "Không có idTL"; exit;
}
$id = intval($_GET['idTL']);

$res = mysqli_query($connect, "SELECT * FROM theloai WHERE idTL=$id");
$d = mysqli_fetch_assoc($res);

if (isset($_POST['Sua'])) {
    $theloai = mysqli_real_escape_string($connect, $_POST['TenTL']);
    $thutu = intval($_POST['ThuTu']);
    $an = intval($_POST['AnHien']);

    $ten_file_tai_len = isset($_FILES['image']['name']) ? $_FILES['image']['name'] : '';
    if ($ten_file_tai_len != "" && $_FILES['image']['error'] == 0) {
        $icon = basename($ten_file_tai_len);
    } else {
        $icon = isset($_POST['ten_anh']) ? $_POST['ten_anh'] : '';
    }

    $check = mysqli_query($connect, "SELECT COUNT(*) as cnt FROM theloai WHERE icon='" . mysqli_real_escape_string($connect, $icon) . "'");
    $rowc = mysqli_fetch_assoc($check);
    if ($rowc['cnt'] == 0 || $ten_file_tai_len == "") {
        $sql = "UPDATE theloai SET TenTL='$theloai', ThuTu='$thutu', AnHien='$an', icon='$icon' WHERE idTL='$id'";
        if ($ten_file_tai_len != "" && $_FILES['image']['error'] == 0) {
            move_uploaded_file($_FILES['image']['tmp_name'], "../image/" . $ten_file_tai_len);
        
            if (!empty($_POST['ten_anh'])) {
                $old = "../image/" . $_POST['ten_anh'];
                if (file_exists($old)) unlink($old);
            }
        }
        if (mysqli_query($connect, $sql)) {
            echo "<script>alert('Sua thanh cong'); location.href='theloai.php';</script>";
            exit;
        } else {
            echo "Lỗi: " . mysqli_error($connect);
        }
    } else {
        echo "<script>alert('anh bi trung ten'); location.href='theloai_sua.php?idTL=$id';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Sua The Loai</title></head>
<body>
<h2>Sua The Loai</h2>
<form action="" method="post" enctype="multipart/form-data">
    <table>
        <tr><td>Ten The Loai</td><td><input type="text" name="TenTL" value="<?php echo htmlspecialchars($d['TenTL']); ?>"></td></tr>
        <tr><td>Thu Tu</td><td><input type="number" name="ThuTu" value="<?php echo htmlspecialchars($d['ThuTu']); ?>"></td></tr>
        <tr>
            <td>An Hien</td>
            <td>
                <select name="AnHien">
                    <option value="0" <?php if($d['AnHien']==0) echo "selected"; ?>>An</option>
                    <option value="1" <?php if($d['AnHien']==1) echo "selected"; ?>>Hien</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>Icon</td>
            <td>
                <?php if($d['icon'] != ''): ?><img src="../image/<?php echo htmlspecialchars($d['icon']); ?>" width="40" height="40"><?php endif; ?>
                <br>
                <input type="file" name="image">
                <input type="hidden" name="ten_anh" value="<?php echo htmlspecialchars($d['icon']); ?>">
            </td>
        </tr>
        <tr><td></td><td><input type="submit" name="Sua" value="Sua"></td></tr>
    </table>
</form>
<p><a href="theloai.php">Back to list</a></p>
</body>
</html>
