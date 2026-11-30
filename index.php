<?php
include 'db.php';

// ၁။ CREATE (Form ကနေ Submit နှိပ်ရင် Data အသစ်ထည့်ခြင်း)
if (isset($_POST['create'])) {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $date  = $_POST['date'];

    $stmt = $conn->prepare("INSERT INTO users (name, email, date) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $date);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php"); // Page ပြန် refresh လုပ်ရန်
    exit();
}

// ၂။ DELETE (Delete ခလုတ်နှိပ်ရင် Data ဖျက်ခြင်း)
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();
}

// ၃။ READ (users table ထဲက Data အားလုံး ဆွဲထုတ်ခြင်း)
$result = $conn->query("SELECT id, name, email, date FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users CRUD (Browser)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        form { margin-bottom: 25px; padding: 15px; border: 1px solid #ccc; width: 320px; border-radius: 6px; }
        input { width: 95%; padding: 8px; margin: 6px 0 12px; }
        button { padding: 8px 16px; background: #28a745; color: white; border: none; cursor: pointer; border-radius: 4px; }
        table { border-collapse: collapse; width: 100%; max-width: 750px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn-edit { color: #007bff; text-decoration: none; margin-right: 10px; }
        .btn-del { color: #dc3545; text-decoration: none; }
    </style>
</head>
<body>

    <h2>User အသစ် ထည့်ရန် (Create)</h2>
    <form method="POST" action="index.php">
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Date:</label>
        <input type="date" name="date" required>

        <button type="submit" name="create">Add User</button>
    </form>

    <h2>Users စာရင်း (Read / Update / Delete)</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Date</th>
            <th>Action</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['date']) ?></td>
                    <td>
                        <a class="btn-edit" href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                        <a class="btn-del" href="index.php?delete=<?= $row['id'] ?>" onclick="return confirm('တကယ်ဖျက်မှာ သေချာပါသလား?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">Data မရှိသေးပါ။</td></tr>
        <?php endif; ?>
    </table>

</body>
</html>