<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$item) die("Item not found!");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    $stmt = $pdo->prepare("UPDATE items SET name = ?, price = ?, quantity = ? WHERE id = ?");
    $stmt->execute([$name, $price, $quantity, $id]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Item</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Edit Item</h1>
        <form action="edit.php" method="post" class="form">
            <input type="hidden" name="id" value="<?= $item['id'] ?>">

            <label>Name:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($item['name']) ?>" required>

            <label>Price ($):</label>
            <input type="number" step="0.01" name="price" value="<?= $item['price'] ?>" required>

            <label>Quantity:</label>
            <input type="number" name="quantity" value="<?= $item['quantity'] ?>" required>

            <button class="btn-submit" type="submit">Update Item</button>
        </form>
        <a class="btn-back" href="index.php">Back</a>
    </div>
</body>
</html>