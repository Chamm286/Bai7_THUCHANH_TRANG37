<?php
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Them The Loai</title></head>
<body>
<h2>Them The Loai</h2>
<form action="theloai_them_xl.php" method="post" enctype="multipart/form-data">
    <table>
        <tr>
            <td>Ten The Loai</td>
            <td><input type="text" name="TenTL" required></td>
        </tr>
        <tr>
            <td>Thu Tu</td>
            <td><input type="number" name="ThuTu" value="0"></td>
        </tr>
        <tr>
            <td>An Hien</td>
            <td>
                <select name="AnHien">
                    <option value="0">An</option>
                    <option value="1" selected>Hien</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>icon</td>
            <td><input type="file" name="image" accept="image/*"></td>
        </tr>
        <tr>
            <td></td>
            <td>
                <input type="submit" name="Them" value="Them">
                <input type="reset" value="Huy">
            </td>
        </tr>
    </table>
</form>
<p><a href="theloai.php">Back to list</a></p>
</body>
</html>
