<?php
include 'db.php';

// ပြင်မယ့် ID ကို URL ကနေ ယူခြင်း
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];

// UPDATE ခလုတ်နှိပ်ရင် Database ထဲ ပြင်ဆင်ခြင်း
if (isset($_POST['update'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $date  = $_POST['date'];

    $stmt = $conn->prepare("UPDATE users SET name = ?, email = ?, date = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $email, $date, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();
}

// လက်ရှိ Data ကို Form ထဲ ပြန်ပြဖို့ ဆွဲထုတ်ခြင်း
$stmt = $conn->prepare("SELECT name, email, date FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User မတွေ့ပါ။");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        form { padding: 15px; border: 1px solid #ccc; width: 320px; border-radius: 6px; }
        input { width: 95%; padding: 8px; margin: 6px 0 12px; }
        button { padding: 8px 16px; background: #007bff; color: white; border: none; cursor: pointer; border-radius: 4px; }
        a { margin-left: 10px; text-decoration: none; color: #555; }
    </style>
</head>
<body>

    <h2>User အချက်အလက် ပြင်ရန် (Update)</h2>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>

        <label>Date:</label>
        <input type="date" name="date" value="<?= htmlspecialchars($user['date']) ?>" required>

        <button type="submit" name="update">Update</button>
        <a href="index.php">Cancel</a>
    </form>

</body>
</html>