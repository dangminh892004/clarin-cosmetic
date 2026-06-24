<?php
// Script to fix password hash issue
$conn = new mysqli("localhost", "root", "", "clarins_cosmetics");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update admin password with SHA2 hash
$password = "admin123";
$hashed_password = hash('sha256', $password);

$sql = "UPDATE users SET password = ? WHERE email = 'admin@clarins.com'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $hashed_password);

if ($stmt->execute()) {
    echo "✅ Admin password updated successfully!";
    echo "<br>Email: admin@clarins.com";
    echo "<br>Password: admin123";
    echo "<br><a href='../public/index.php'>Back to Home</a>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
