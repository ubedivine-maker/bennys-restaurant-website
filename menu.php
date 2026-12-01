<?php
require_once 'includes/db_connect.php';

$menu_sql = "SELECT * FROM menu_items ORDER BY category, id";
$menu_result = $conn->query($menu_sql);

$cat_sql = "SELECT DISTINCT category FROM menu_items ORDER BY category";
$cat_result = $conn->query($cat_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Menu | Benny's</title>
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
            <li><a href="menu.php" class="active">Our Menu</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="reservation.php">Table Reservation</a></li>
            <li><a href="contact.php">Contact Us</a></li>
        </ul>
    </nav>
</header>

<main class="container">
    <div class="section-title">
        <h2>Our Menu</h2>
        <div class="divider"></div>
        <p>Hand-roasted Rwandan Bourbon coffee and wholesome traditional dishes crafted from scratch</p>
    </div>

    <div class="filter-bar">
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">All Items</button>
            <?php if ($cat_result && $cat_result->num_rows > 0): ?>
                <?php while ($cat = $cat_result->fetch_assoc()): ?>
                    <button class="filter-btn" data-filter="<?php echo htmlspecialchars($cat['category']); ?>">
                        <?php echo htmlspecialchars($cat['category']); ?>
                    </button>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>

        <div class="search-box">
            <input type="text" id="menuSearch" placeholder="Search dishes or coffee...">
        </div>
    </div>

    <div class="grid-3">
        <?php if ($menu_result && $menu_result->num_rows > 0): ?>
            <?php while ($item = $menu_result->fetch_assoc()): ?>
                <div class="card menu-item-card"
                     data-category="<?php echo htmlspecialchars($item['category']); ?>"
                     data-name="<?php echo htmlspecialchars($item['item_name']); ?>"
                     data-desc="<?php echo htmlspecialchars($item['description']); ?>">
                    <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['item_name']); ?>">
                    <div class="card-body">
                        <span class="badge"><?php echo htmlspecialchars($item['category']); ?></span>
                        <h3><?php echo htmlspecialchars($item['item_name']); ?></h3>
                        <p><?php echo htmlspecialchars($item['description']); ?></p>
                        <div class="price"><?php echo number_format($item['price'], 0); ?> RWF</div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No menu items found in the database. Please import <code>restaurant_db.sql</code>.</p>
        <?php endif; ?>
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
