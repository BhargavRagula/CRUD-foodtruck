<?php
$menuFile = 'data/menu.json';
$menuItems = file_exists($menuFile) ? json_decode(file_get_contents($menuFile), true) : [];
$itemCount = count($menuItems);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admin dashboard for Street Bites Food Truck menu management">
    <title>Admin Dashboard - Menu Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header role="banner">
        <h1>Admin Dashboard</h1>
        <nav role="navigation" aria-label="Main navigation">
            <a href="index.php">View Live Site</a>
        </nav>
    </header>

    <main role="main">
        <section aria-labelledby="menu-heading">
            <div class="admin-header">
                <h2 id="menu-heading">Menu Management</h2>
                <span class="item-count" aria-live="polite"><?= $itemCount ?> item<?= $itemCount !== 1 ? 's' : '' ?></span>
            </div>
            
            <a href="create.php" class="btn btn-primary btn-large">+ Add New Menu Item</a>

            <?php if (empty($menuItems)): ?>
                <div class="empty-state" role="status">
                    <p>No menu items yet. <a href="create.php">Add the first item</a></p>
                </div>
            <?php else: ?>
                <div class="table-responsive" role="region" aria-labelledby="menu-heading" aria-live="polite">
                    <table>
                        <caption>Current menu items with edit and delete options</caption>
                        <thead>
                            <tr>
                                <th scope="col">Item Name</th>
                                <th scope="col">Description</th>
                                <th scope="col">Price</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($menuItems as $id => $item): ?>
                            <tr>
                                <td data-label="Item Name">
                                    <strong><?= htmlspecialchars($item['name']) ?></strong>
                                </td>
                                <td data-label="Description">
                                    <?= htmlspecialchars(substr($item['description'], 0, 50)) ?><?= strlen($item['description']) > 50 ? '...' : '' ?>
                                </td>
                                <td data-label="Price">
                                    $<?= number_format($item['price'], 2) ?>
                                </td>
                                <td data-label="Actions">
                                    <a href="update.php?id=<?= $id ?>" class="btn btn-secondary btn-sm" title="Edit <?= htmlspecialchars($item['name']) ?>">Edit</a>
                                    <a href="delete.php?id=<?= $id ?>" class="btn btn-danger btn-sm" title="Delete <?= htmlspecialchars($item['name']) ?>">Delete</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="admin-info" aria-labelledby="info-heading">
            <h3 id="info-heading">Quick Stats</h3>
            <ul>
                <li>Total Menu Items: <strong><?= $itemCount ?></strong></li>
                <li><a href="index.php">View public site</a></li>
                <li><a href="create.php">Add new item</a></li>
            </ul>
        </section>
    </main>

    <footer role="contentinfo">
        <p>&copy; 2026 Street Bites Food Truck. All rights reserved.</p>
    </footer>
</body>
</html>