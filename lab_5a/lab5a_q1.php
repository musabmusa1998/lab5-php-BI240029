<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
    <style>
        table, td { border: 1px solid #444; border-collapse: collapse; padding: 6px 12px; }
    </style>
</head>
<body>
<?php
$name   = "MUSAB ALI MOHAMED MUSA";
$matric = "BI240029";
$course = "Information Security (BIS), FSKTM, UTHM";
$year   = "2";
$address = "Universiti Tun Hussein Onn Malaysia, 86400 Parit Raja, Batu Pahat, Johor";
?>
<table>
    <tr>
        <td>Name</td>
        <td><?php echo "$name"; ?></td>
    </tr>
    <tr>
        <td>Matric number</td>
        <td><?php echo "$matric"; ?></td>
    </tr>
    <tr>
        <td>Course</td>
        <td><?php echo "$course"; ?></td>
    </tr>
    <tr>
        <td>Year of study</td>
        <td><?php echo "$year"; ?></td>
    </tr>
    <tr>
        <td>Address</td>
        <td><?php echo "$address"; ?></td>
    </tr>
</table>
</body>
</html>
