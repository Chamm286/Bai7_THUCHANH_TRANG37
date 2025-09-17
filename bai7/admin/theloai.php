<?php
include_once('../connect.php');
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>DANH SÁCH THỂ LOẠI</title>
    <style>
        table { border-collapse: collapse; width: 90%; margin: 20px auto; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background:#f4f4f4; }
        img { max-width:40px; height:40px; }
        a { text-decoration:none; color:#0066cc; }
    </style>
</head>
<body>
<h2 style="text-align:center;">DANH SÁCH THỂ LOẠI</h2>
<table>
    <tr>
        <th>Ten The Loai</th>
        <th>Thu Tu</th>
        <th>An Hien</th>
        <th>Bieu tuong</th>
        <th colspan="2">Thao tác</th>
    </tr>
    <?php
    $sql = "SELECT * FROM theloai ORDER BY idTL";
    $results = mysqli_query($connect, $sql);
    while ($rows = mysqli_fetch_assoc($results)) {
    ?>
    <tr>
        <td><?php echo htmlspecialchars($rows['TenTL']); ?></td>
        <td><?php echo htmlspecialchars($rows['ThuTu']); ?></td>
        <td><?php echo ($rows['AnHien']==1) ? 'Hien' : 'An'; ?></td>
        <td>
            <?php if ($rows['icon'] != ''): ?>
                <img src="../image/<?php echo htmlspecialchars($rows['icon']); ?>" alt="icon">
            <?php endif; ?>
        </td>
        <td><a href="theloai_sua.php?idTL=<?php echo $rows['idTL']; ?>">Sua</a></td>
        <td><a href="theloai_xoa.php?idTL=<?php echo $rows['idTL']; ?>" onclick="return confirm('Ban co chac chan khong?');">Xoa</a></td>
    </tr>
    <?php } mysqli_close($connect); ?>
</table>
<p style="text-align:center;"><a href="theloai_them.php">Them</a></p>
</body>
</html>
