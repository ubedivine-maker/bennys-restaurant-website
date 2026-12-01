<?php
require_once 'includes/db_connect.php';
$featured_sql = "SELECT * FROM menu_items LIMIT 3";
$featured_result = $conn->query($featured_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benny's | Rwandan Coffee & Local Cuisine</title>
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
            <li><a href="index.php" class="active">Home</a></li>
            <li><a href="menu.php">Our Menu</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="reservation.php">Table Reservation</a></li>
            <li><a href="contact.php">Contact Us</a></li>
        </ul>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <h2>Welcome to Benny's</h2>
        <p>Where freshly roasted Rwandan specialty coffee meets authentic local dishes, warm culture, and timeless neighborhood hospitality on KK 79 Ave.</p>
        <a href="menu.php" class="btn">Explore Our Menu</a>
        <a href="reservation.php" class="btn btn-outline">Reserve a Table</a>
    </div>
</section>

<main class="container">
    <section class="section-title">
        <h2>Rooted in Culture &amp; Community</h2>
        <div class="divider"></div>
        <p>Born from a deep love of Rwandan heritage and meaningful connection, Benny's welcomes you for cozy dine-in meals, bespoke catering, and intimate cultural gatherings.</p>
    </section>

    <section style="margin-top: 3rem;">
        <div class="section-title">
            <h2>Featured Signature Meals</h2>
            <div class="divider"></div>
            <p>Prepared fresh daily using locally sourced Rwandan ingredients</p>
        </div>

        <div class="grid-3">
            <?php if ($featured_result && $featured_result->num_rows > 0): ?>
                <?php while ($row = $featured_result->fetch_assoc()): ?>
                    <div class="card">
                        <img src="images/<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['item_name']); ?>">
                        <div class="card-body">
                            <span class="badge"><?php echo htmlspecialchars($row['category']); ?></span>
                            <h3><?php echo htmlspecialchars($row['item_name']); ?></h3>
                            <p><?php echo htmlspecialchars($row['description']); ?></p>
                            <div class="price"><?php echo number_format($row['price'], 0); ?> RWF</div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No featured items available at the moment.</p>
            <?php endif; ?>
        </div>

        <div style="text-align: center; margin-top: 2.2rem;">
            <a href="menu.php" class="btn">View Full Menu &rarr;</a>
        </div>
    </section>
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
