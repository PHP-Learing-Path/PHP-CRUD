<?php
$projectName = "My First PHP Project";
$today = date("Y-m-d");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($projectName) ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($projectName) ?></h1>
    <p>Hello from XAMPP on Windows! Today's date is <?= htmlspecialchars($today) ?>.</p>
</body>
</html>