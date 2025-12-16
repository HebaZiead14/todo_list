<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) die("Item not found!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Item Details</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Item Details</h1>
        <p><strong>ID:</strong> <?= $item['id'] ?></p>
        <p><strong>Name:</strong> <?= htmlspecialchars($item['name']) ?></p>
        <p><strong>Price:</strong> $<?= number_format($item['price'],2) ?></p>
        <p><strong>Quantity:</strong> <?= $item['quantity'] ?></p>
        <p><strong>Created At:</strong> <?= $item['created_at'] ?></p>

        <a class="btn-back" href="index.php">Back</a>
    </div>
</body>
</html>