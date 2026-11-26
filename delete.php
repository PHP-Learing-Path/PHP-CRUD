<?php
include 'connDB.php';

$id = 1; // ဖျက်ချင်တဲ့ row ရဲ့ id

$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "ID = $id ကို ဖျက်ပြီးပါပြီ။";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>