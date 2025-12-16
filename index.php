<?php
include 'config.php';

$stmt = $pdo->query("SELECT * FROM items ORDER BY created_at ASC");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Product Management</h1>
        <a class="btn-add" href="create.php">+ Add New Item</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price ($)</th>
                    <th>Quantity</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= $item['id'] ?></td>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= number_format($item['price'],2) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td>
                        <a class="btn-show" href="show.php?id=<?= $item['id'] ?>">Show</a>
                        <a class="btn-edit" href="edit.php?id=<?= $item['id'] ?>">Edit</a>
                        <a class="btn-delete" href="delete.php?id=<?= $item['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>