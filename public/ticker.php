<?php
date_default_timezone_set("Asia/Ho_Chi_Minh");
$datetime = date("Y-m-d H:i:s");
$location = "Hanoi, Vietnam"; // Vị trí địa lý có thể thay đổi

echo "<div style=' color: white; padding: 5px; text-align: center;'>";
echo "Current Date and Time: " . $datetime . " | Location: " . $location;
echo "</div>";
?>

