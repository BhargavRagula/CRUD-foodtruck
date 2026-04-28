<?php
$menuFile = 'data/menu.json';
$msgFile = 'data/messages.json';
$menuItems = file_exists($menuFile) ? json_decode(file_get_contents($menuFile), true) : [];

$errors = [];
$success = false;
$errorCount = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $eventDate = trim($_POST['eventDate'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $guestCount = trim($_POST['guestCount'] ?? '');

    // Server-side validation
    if (empty($name)) {
        $errors['name'] = "Name is required.";
    } elseif (strlen($name) < 2) {
        $errors['name'] = "Name must be at least 2 characters.";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email address.";
    }
    
    if (empty($message) || strlen($message) < 10) {
        $errors['message'] = "Event details must be at least 10 characters.";
    }
    
    if (empty($eventDate)) {
        $errors['eventDate'] = "Event date is required.";
    }
    
    if (empty($location)) {
        $errors['location'] = "Event location is required.";
    }
    
    if (empty($guestCount) || !is_numeric($guestCount) || $guestCount < 1) {
        $errors['guestCount'] = "Please enter a valid number of guests.";
    }

    $errorCount = count($errors);

    if (empty($errors)) {
        $messages = file_exists($msgFile) ? json_decode(file_get_contents($msgFile), true) : [];
        $messages[] = [
            'date' => date('Y-m-d H:i:s'),
            'name' => htmlspecialchars($name),
            'email' => htmlspecialchars($email),
            'eventDate' => htmlspecialchars($eventDate),
            'location' => htmlspecialchars($location),
            'guestCount' => intval($guestCount),
            'message' => htmlspecialchars($message)
        ];
        file_put_contents($msgFile, json_encode($messages, JSON_PRETTY_PRINT));
        $success = true;
    }
}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Street Bites Food Truck - Gourmet street food and catering services">
    <title>Street Bites Food Truck - Menu & Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header role="banner">
        <h1>Street Bites Food Truck</h1>
        <nav role="navigation" aria-label="Main navigation">
            <a href="#menu">Our Menu</a> | 
            <a href="#book">Book Us</a> | 
            <a href="admin.php">Admin Login</a>
        </nav>
    </header>

    <main role="main">
        <section id="menu">
            <h2>Current Menu</h2>
            <div class="menu-grid" role="list" aria-label="Food menu items">
                <?php if (empty($menuItems)): ?>
                    <p>Menu is updating. Check back soon!</p>
                <?php else: foreach ($menuItems as $item): ?>
                    <article class="card" role="listitem">
                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                        <p><?= htmlspecialchars($item['description']) ?></p>
                        <p class="price" aria-label="Price">$<?= number_format($item['price'], 2) ?></p>
                    </article>
                <?php endforeach; endif; ?>
            </div>
        </section>

        <section id="book" aria-labelledby="book-heading">
            <h2 id="book-heading">Book the Truck</h2>
            
            <?php if ($success): ?>
                <div class="success-msg" role="status" aria-live="polite" aria-atomic="true">
                    ✓ Thanks! We received your request and will contact you soon.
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

            <form action="index.php#book" method="POST" novalidate aria-labelledby="book-heading">
                <fieldset>
                    <legend>Event Booking Information</legend>
                    
                    <div class="form-group">
                        <label for="name">Your Name <span aria-label="required">*</span></label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            required 
                            aria-required="true"
                            aria-describedby="<?= isset($errors['name']) ? 'name-error' : 'name-help' ?>"
                            value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                            maxlength="100">
                        <span class="help-text" id="name-help">Enter your full name</span>
                        <?php if (isset($errors['name'])): ?>
                            <span class="error-msg" id="name-error" aria-live="polite">⚠ <?= $errors['name'] ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address <span aria-label="required">*</span></label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            required 
                            aria-required="true"
                            aria-describedby="<?= isset($errors['email']) ? 'email-error' : 'email-help' ?>"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                            maxlength="255">
                        <span class="help-text" id="email-help">We'll use this to confirm your booking</span>
                        <?php if (isset($errors['email'])): ?>
                            <span class="error-msg" id="email-error" aria-live="polite">⚠ <?= $errors['email'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="eventDate">Event Date <span aria-label="required">*</span></label>
                        <input 
                            type="date" 
                            id="eventDate" 
                            name="eventDate" 
                            required 
                            aria-required="true"
                            aria-describedby="<?= isset($errors['eventDate']) ? 'eventDate-error' : '' ?>"
                            value="<?= htmlspecialchars($_POST['eventDate'] ?? '') ?>">
                        <?php if (isset($errors['eventDate'])): ?>
                            <span class="error-msg" id="eventDate-error" aria-live="polite">⚠ <?= $errors['eventDate'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="location">Event Location <span aria-label="required">*</span></label>
                        <input 
                            type="text" 
                            id="location" 
                            name="location" 
                            required 
                            aria-required="true"
                            aria-describedby="<?= isset($errors['location']) ? 'location-error' : 'location-help' ?>"
                            value="<?= htmlspecialchars($_POST['location'] ?? '') ?>"
                            maxlength="200">
                        <span class="help-text" id="location-help">Street address or venue name</span>
                        <?php if (isset($errors['location'])): ?>
                            <span class="error-msg" id="location-error" aria-live="polite">⚠ <?= $errors['location'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="guestCount">Expected Number of Guests <span aria-label="required">*</span></label>
                        <input 
                            type="number" 
                            id="guestCount" 
                            name="guestCount" 
                            required 
                            aria-required="true"
                            aria-describedby="<?= isset($errors['guestCount']) ? 'guestCount-error' : 'guestCount-help' ?>"
                            value="<?= htmlspecialchars($_POST['guestCount'] ?? '') ?>"
                            min="1" max="5000">
                        <span class="help-text" id="guestCount-help">Approximate number of attendees</span>
                        <?php if (isset($errors['guestCount'])): ?>
                            <span class="error-msg" id="guestCount-error" aria-live="polite">⚠ <?= $errors['guestCount'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="message">Event Details <span aria-label="required">*</span></label>
                        <textarea 
                            id="message" 
                            name="message" 
                            rows="5" 
                            required 
                            aria-required="true"
                            aria-describedby="<?= isset($errors['message']) ? 'message-error' : 'message-help' ?>"
                            maxlength="1000"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
                        <span class="help-text" id="message-help">Tell us about your event (type of event, special requests, dietary needs, etc.)</span>
                        <?php if (isset($errors['message'])): ?>
                            <span class="error-msg" id="message-error" aria-live="polite">⚠ <?= $errors['message'] ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Submit Booking Request</button>
                        <button type="reset" class="btn btn-secondary">Clear Form</button>
                    </div>
                </fieldset>
            </form>
        </section>
    </main>

    <footer role="contentinfo">
        <p>&copy; 2026 Street Bites Food Truck. All rights reserved.</p>
    </footer>
</body>
</html>