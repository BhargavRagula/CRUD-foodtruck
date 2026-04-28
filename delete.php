<?php
$menuFile = 'data/menu.json';
$id = $_GET['id'] ?? null;
$menuItems = file_exists($menuFile) ? json_decode(file_get_contents($menuFile), true) : [];

if ($id === null || !isset($menuItems[$id])) {
    header("Location: admin.php");
    exit;
}

$item = $menuItems[$id];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $confirm = $_POST['confirm'] ?? '';
    if ($confirm === 'yes') {
        unset($menuItems[$id]);
        $menuItems = array_values($menuItems); // Re-index array
        file_put_contents($menuFile, json_encode($menuItems, JSON_PRETTY_PRINT));
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Menu Item - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header role="banner">
        <h1>Admin Dashboard</h1>
        <nav role="navigation" aria-label="Main navigation">
            <a href="index.php">View Live Site</a> | <a href="admin.php">Back to Menu</a>
        </nav>
    </header>

    <main role="main">
        <?php if ($success): ?>
            <div class="success-msg" role="status" aria-live="polite" aria-atomic="true">
                ✓ Item deleted successfully! <a href="admin.php">Back to menu</a>
            </div>
        <?php else: ?>
            <h2 id="confirm-title">Confirm Deletion</h2>
            <div class="delete-warning" role="alert">
                <p><strong>Are you sure you want to delete this menu item?</strong></p>
                <div class="item-preview" aria-labelledby="item-name">
                    <h3 id="item-name"><?= htmlspecialchars($item['name']) ?></h3>
                    <p><?= htmlspecialchars($item['description']) ?></p>
                    <p class="price">$<?= number_format($item['price'], 2) ?></p>
                </div>
                <p class="warning-text">This action cannot be undone.</p>
            </div>

            <form action="delete.php?id=<?= $id ?>" method="POST" aria-labelledby="confirm-title">
                <fieldset>
                    <legend>Delete Confirmation</legend>
                    <input type="hidden" name="confirm" value="yes">
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-danger" aria-label="Yes, delete this item permanently">
                            Yes, Delete Item
                        </button>
                        <a href="admin.php" class="btn btn-secondary" role="button">
                            No, Cancel
                        </a>
                    </div>
                </fieldset>
            </form>
        <?php endif; ?>
    </main>

    <footer role="contentinfo">
        <p>&copy; 2026 Street Bites Food Truck Admin. All rights reserved.</p>
    </footer>
</body>
</html>