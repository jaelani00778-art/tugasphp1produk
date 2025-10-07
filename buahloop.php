<?php
$buah = ["Apel", "Mangga", "Jeruk", "Pisang", "Anggur"];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buah</title>
</head>
<body>
    <table border="1">
        <tr>
            <th>Nama Buah</th>
        </tr>
        <?php foreach ($buah as $nama) { ?>
        <tr>
            <td><?php echo $nama; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
