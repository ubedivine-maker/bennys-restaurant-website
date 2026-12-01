<?php
require_once 'includes/db_connect.php';

$success_msg = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $reservation_date = trim($_POST['reservation_date'] ?? '');
    $reservation_time = trim($_POST['reservation_time'] ?? '');
    $guests = intval($_POST['guests'] ?? 0);

    if (empty($customer_name) || empty($email) || empty($phone) || empty($reservation_date) || empty($reservation_time) || $guests < 1) {
        $error_msg = "All fields are required and the number of guests must be at least 1.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Please enter a valid email address.";
    } else {
        $stmt = $conn->prepare("INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssi", $customer_name, $email, $phone, $reservation_date, $reservation_time, $guests);

        if ($stmt->execute()) {
            $success_msg = "Thank you, " . htmlspecialchars($customer_name) . "! Your table for " . $guests . " guest(s) on " . htmlspecialchars($reservation_date) . " at " . htmlspecialchars($reservation_time) . " has been reserved.";
        } else {
            $error_msg = "Unable to save reservation. Please try again.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table Reservation | Benny's</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <nav class="navbar">
        <a href="index.php" class="brand">
            <img src="images/logo.png" alt="Benny's Cafe Logo">
            <div class="brand-text">
                <h1>Benny's</h1>
                <span>Rwandan Coffee &amp; Local Kitchen</span>
            </div>
        </a>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="menu.php">Our Menu</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="reservation.php" class="active">Table Reservation</a></li>
            <li><a href="contact.php">Contact Us</a></li>
        </ul>
    </nav>
</header>

<main class="container">
    <div class="section-title">
        <h2>Reserve a Table</h2>
        <div class="divider"></div>
        <p>Book your cozy corner at Benny's (Open daily from 6:00 AM to 8:00 PM)</p>
    </div>

    <div class="form-card">
        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success"><?php echo $success_msg; ?></div>
        <?php endif; ?>

        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-error"><?php echo $error_msg; ?></div>
        <?php endif; ?>

        <form id="reservationForm" method="POST" action="reservation.php">
            <div class="form-group">
                <label for="customer_name">Full Name *</label>
                <input type="text" id="customer_name" name="customer_name" placeholder="e.g., Divine Ube" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" placeholder="e.g., guest@example.com" required>
            </div>

            <div class="form-group">
                <label for="phone">Telephone Number *</label>
                <input type="tel" id="phone" name="phone" placeholder="e.g., +250 789 458 332" required>
            </div>

            <div class="form-group">
                <label for="reservation_date">Reservation Date *</label>
                <input type="date" id="reservation_date" name="reservation_date" min="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-group">
                <label for="reservation_time">Reservation Time (6:00 AM – 8:00 PM) *</label>
                <input type="time" id="reservation_time" name="reservation_time" min="06:00" max="20:00" required>
            </div>

            <div class="form-group">
                <label for="guests">Number of Guests *</label>
                <input type="number" id="guests" name="guests" min="1" max="30" value="2" required>
            </div>

            <button type="submit" class="btn" style="width: 100%;">Confirm Table Reservation</button>
        </form>
    </div>
</main>

<footer>
    <div class="footer-grid">
        <div>
            <h4>Benny's Café &amp; Kitchen</h4>
            <p>Rwandan-grown specialty coffee, authentic local food, and curated cultural experiences.</p>
        </div>
        <div>
            <h4>Visit &amp; Contact</h4>
            <p>Location: KK 79 Ave, Kigali, Rwanda</p>
            <p>Phone: +250 789 458 332</p>
            <p>Email: ubedivine@gmail.com</p>
        </div>
        <div>
            <h4>Opening Hours</h4>
            <p>Monday – Sunday: 6:00 AM – 8:00 PM</p>
            <p>Dine-In • Catering • Luxury Cultural Events</p>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; <?php echo date("Y"); ?> Benny's Restaurant. All Rights Reserved.
    </div>
</footer>

<script src="js/script.js"></script>
</body>
</html>
