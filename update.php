<?php
include 'connDB.php';

$id    = 1; // ပြင်ချင်တဲ့ row ရဲ့ id
$name  = "Lae Yi";
$email = "zinlaeyee.zly@gmail.com";
$date  = "2003-03-04";

$stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, date = ? WHERE id = ?");
$stmt->bind_param("sssi", $name, $email, $date, $id);

if ($stmt->execute()) {
    echo "ID = $id ရဲ့ data ကို ပြင်ဆင်ပြီးပါပြီ။";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>