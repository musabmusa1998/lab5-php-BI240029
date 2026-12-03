<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q3</title>
</head>
<body>
<?php
// Function to calculate the area of a rectangle
function calculateArea($width, $height)
{
    return $width * $height;
}

$width  = 4;
$height = 2;
$area   = calculateArea($width, $height);
?>
<h3>The area of a rectangle with a width of <?php echo $width; ?> and <?php echo $height; ?> is <?php echo $area; ?></h3>
</body>
</html>
