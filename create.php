<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    if ($name && $price >= 0 && $quantity >= 0) {
        $stmt = $pdo->prepare("INSERT INTO items (name, price, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$name, $price, $quantity]);
        header('Location: index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Item</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Add New Item</h1>
        <form action="create.php" method="post" class="form">
            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Price ($):</label>
            <input type="number" step="0.01" name="price" required>

            <label>Quantity:</label>
            <input type="number" name="quantity" required>

            <button class="btn-submit" type="submit">Add Item</button>
        </form>
        <a class="btn-back" href="index.php">Back</a>
    </div>
</body>
</html>