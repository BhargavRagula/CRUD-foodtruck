<?php
$menuFile = 'data/menu.json';
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = trim($_POST['price'] ?? '');

    // Server-side validation
    if (empty($name) || strlen($name) < 2) {
        $errors['name'] = "Item name is required and must be at least 2 characters.";
    }
    if (empty($description) || strlen($description) < 10) {
        $errors['description'] = "Description is required and must be at least 10 characters.";
    }
    if (empty($price) || !is_numeric($price) || floatval($price) <= 0) {
        $errors['price'] = "Price must be a valid positive number.";
    }

    if (empty($errors)) {
        $menuItems = file_exists($menuFile) ? json_decode(file_get_contents($menuFile), true) : [];
        
        $newItem = [
            'name' => htmlspecialchars($name),
            'description' => htmlspecialchars($description),
            'price' => floatval($price)
        ];
        
        $menuItems[] = $newItem;
        file_put_contents($menuFile, json_encode($menuItems, JSON_PRETTY_PRINT));
        $success = true;
    }
}
$errorCount = count($errors);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Menu Item - Admin</title>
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
        <h2 id="page-title">Add New Menu Item</h2>

        <?php if ($success): ?>
            <div class="success-msg" role="status" aria-live="polite" aria-atomic="true">
                ✓ Item added successfully! <a href="admin.php">Back to menu</a>
            </div>
        <?php endif; ?>

        <?php if ($errorCount > 0): ?>
            <div class="error-summary" role="alert" aria-live="assertive" aria-atomic="true">
                <h3 id="error-count">Please correct <?= $errorCount ?> error<?= $errorCount !== 1 ? 's' : '' ?>:</h3>
                <ul aria-labelledby="error-count">
                    <?php foreach ($errors as $field => $error): ?>
                        <li><a href="#<?= $field ?>"><?= $error ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="create.php" method="POST" novalidate aria-labelledby="page-title">
            <fieldset>
                <legend>Menu Item Details</legend>

                <div class="form-group">
                    <label for="name">Item Name <span aria-label="required">*</span></label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        required 
                        aria-required="true"
                        aria-describedby="<?= isset($errors['name']) ? 'name-error' : 'name-help' ?>"
                        value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                        maxlength="100"
                        autofocus>
                    <span class="help-text" id="name-help">e.g., Classic Cheeseburger</span>
                    <?php if (isset($errors['name'])): ?>
                        <span class="error-msg" id="name-error" aria-live="polite">⚠ <?= $errors['name'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="description">Description <span aria-label="required">*</span></label>
                    <textarea 
                        id="description" 
                        name="description" 
                        rows="4" 
                        required 
                        aria-required="true"
                        aria-describedby="<?= isset($errors['description']) ? 'description-error' : 'description-help' ?>"
                        maxlength="500"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                    <span class="help-text" id="description-help">Detailed description of the menu item</span>
                    <?php if (isset($errors['description'])): ?>
                        <span class="error-msg" id="description-error" aria-live="polite">⚠ <?= $errors['description'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="price">Price ($) <span aria-label="required">*</span></label>
                    <input 
                        type="number" 
                        id="price" 
                        name="price" 
                        step="0.01" 
                        min="0.01" 
                        required 
                        aria-required="true"
                        aria-describedby="<?= isset($errors['price']) ? 'price-error' : 'price-help' ?>"
                        value="<?= htmlspecialchars($_POST['price'] ?? '') ?>">
                    <span class="help-text" id="price-help">Enter price in dollars (e.g., 12.50)</span>
                    <?php if (isset($errors['price'])): ?>
                        <span class="error-msg" id="price-error" aria-live="polite">⚠ <?= $errors['price'] ?></span>
                    <?php endif; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Item</button>
                    <a href="admin.php" class="btn btn-secondary">Cancel</a>
                </div>
            </fieldset>
        </form>
    </main>

    <footer role="contentinfo">
        <p>&copy; 2026 Street Bites Food Truck Admin. All rights reserved.</p>
    </footer>
</body>
</html>