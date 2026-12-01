<?php
require_once 'includes/db_connect.php';

$success_msg = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $customer_name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($customer_name) || empty($email) || empty($subject) || empty($message)) {
        $error_msg = "Please fill in all fields before submitting your message.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = "Please provide a valid email address.";
    } else {
        $stmt = $conn->prepare("INSERT INTO messages (customer_name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $customer_name, $email, $subject, $message);

        if ($stmt->execute()) {
            $success_msg = "Thank you for reaching out to Benny's, " . htmlspecialchars($customer_name) . "! Your message has been received and our team will respond shortly.";
        } else {
            $error_msg = "Something went wrong while sending your message. Please try again.";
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
    <title>Contact Us | Benny's</title>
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
            <li><a href="reservation.php">Table Reservation</a></li>
            <li><a href="contact.php" class="active">Contact Us</a></li>
        </ul>
    </nav>
</header>

<main class="container">
    <div class="section-title">
        <h2>Contact Us</h2>
        <div class="divider"></div>
        <p>Reach out for dine-in questions, bespoke catering, or luxury cultural event bookings</p>
    </div>

    <div class="two-col">
        <div class="info-box">
            <h3>Get In Touch</h3>
            <p style="margin-bottom: 1rem;">We would love to hear from you. Stop by for a cup of freshly roasted Rwandan coffee or send us an inquiry using the form.</p>
            <p style="margin-bottom: 0.6rem;"><strong>Address:</strong> KK 79 Ave, Kigali, Rwanda</p>
            <p style="margin-bottom: 0.6rem;"><strong>Telephone:</strong> +250 789 458 332</p>
            <p style="margin-bottom: 0.6rem;"><strong>Email:</strong> ubedivine@gmail.com</p>
            <p style="margin-bottom: 0.6rem;"><strong>Opening Hours:</strong> Daily, 6:00 AM – 8:00 PM</p>
            <p><strong>Private Bookings:</strong> Available for catering &amp; high-end cultural events.</p>
        </div>

        <div class="form-card" style="width: 100%; max-width: 100%;">
            <?php if (!empty($success_msg)): ?>
                <div class="alert alert-success"><?php echo $success_msg; ?></div>
            <?php endif; ?>

            <?php if (!empty($error_msg)): ?>
                <div class="alert alert-error"><?php echo $error_msg; ?></div>
            <?php endif; ?>

            <form id="contactForm" method="POST" action="contact.php">
                <div class="form-group">
                    <label for="customer_name">Your Name *</label>
                    <input type="text" id="customer_name" name="customer_name" placeholder="Enter your full name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email address" required>
                </div>

                <div class="form-group">
                    <label for="subject">Subject *</label>
                    <input type="text" id="subject" name="subject" placeholder="e.g., Catering Inquiry / Cultural Event / General Question" required>
                </div>

                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="5" placeholder="Write your message here..." required></textarea>
                </div>

                <button type="submit" class="btn" style="width: 100%;">Send Message</button>
            </form>
        </div>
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
