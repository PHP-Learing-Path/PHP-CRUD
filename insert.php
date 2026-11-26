<?php
include 'connDB.php';

$name  = "Lae Yi";
$email = "zinlaeyee.zly@gmail.com";
$date  = "2003-03-04";

$stmt = $conn->prepare("INSERT INTO users (name, email, date) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $date);

if ($stmt->execute()) {
    echo "Data အသစ် ထည့်သွင်းပြီးပါပြီ (ID: " . $stmt->insert_id . ")";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>