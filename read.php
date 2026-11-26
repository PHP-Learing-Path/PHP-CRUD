<?php
 include 'connDB.php';
$sql = "SELECT id, name, email, date FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . 
             " | Name: " . htmlspecialchars($row["name"]) . 
             " | Email: " . htmlspecialchars($row["email"]) . 
             " | Date: " . htmlspecialchars($row["date"]) . "<br>";
    }
} else {
    echo "users table ထဲမှာ data မရှိသေးပါ။";
}

$conn->close();
?>