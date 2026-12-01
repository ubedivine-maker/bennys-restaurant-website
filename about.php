<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Benny's</title>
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
            <li><a href="about.php" class="active">About Us</a></li>
            <li><a href="reservation.php">Table Reservation</a></li>
            <li><a href="contact.php">Contact Us</a></li>
        </ul>
    </nav>
</header>

<main class="container">
    <div class="section-title">
        <h2>Our Story &amp; Heritage</h2>
        <div class="divider"></div>
        <p>A neighborhood sanctuary celebrating Rwandan coffee, traditional flavors, and community</p>
    </div>

    <div class="two-col" style="margin-bottom: 2.5rem;">
        <div class="info-box">
            <h3>Our History</h3>
            <p style="margin-bottom: 1rem;">
                Benny's was born from a genuine love of Rwandan culture, heritage, and good community. Located along KK 79 Ave, we set out to create an intimate, vintage-inspired café where neighbors, artists, and travelers can slow down over a freshly brewed cup of Rwandan-grown and locally roasted coffee alongside comforting home-style meals.
            </p>
            <h3>Mission &amp; Vision</h3>
            <p style="margin-bottom: 0.7rem;">
                <strong>Our Mission:</strong> To honor Rwandan agricultural craftsmanship by serving ethically sourced single-origin coffee and authentic local cuisine in a warm, welcoming space.
            </p>
            <p>
                <strong>Our Vision:</strong> To stand as Kigali's premier neighborhood gathering place where culinary tradition, culture, and refined hospitality unite.
            </p>
        </div>

        <div class="card">
            <img src="images/rwandan_coffee.jpg" alt="Benny's Rwandan Coffee Experience" style="height: 290px;">
            <div class="card-body">
                <h3>Crafted With Rwandan Pride</h3>
                <p>Every bean is harvested from Rwanda's lush volcanic hills and roasted to highlight rich notes of dark cocoa, honey, and bright stone fruit.</p>
            </div>
        </div>
    </div>

    <div class="two-col">
        <div class="info-box">
            <h3>Our Services</h3>
            <ul style="padding-left: 1.2rem; margin-top: 0.6rem;">
                <li style="margin-bottom: 0.7rem;">
                    <strong>Cozy Café Dine-In:</strong> Enjoy relaxed breakfast, lunch, and afternoon coffee service in our vintage dining room.
                </li>
                <li style="margin-bottom: 0.7rem;">
                    <strong>Bespoke Catering:</strong> Tailored Rwandan menus and live specialty coffee bars delivered for private gatherings and corporate functions.
                </li>
                <li>
                    <strong>High-End &amp; Luxury Cultural Events:</strong> Curated private evenings celebrating Rwandan music, art, storytelling, and fine local gastronomy.
                </li>
            </ul>
        </div>

        <div class="info-box">
            <h3>Opening Hours &amp; Location</h3>
            <p style="margin-top: 0.6rem;">We welcome guests seven days a week at <strong>KK 79 Ave</strong>:</p>
            <table class="info-table">
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Hours</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Monday – Friday</td>
                        <td>6:00 AM – 8:00 PM</td>
                    </tr>
                    <tr>
                        <td>Saturday</td>
                        <td>6:00 AM – 8:00 PM</td>
                    </tr>
                    <tr>
                        <td>Sunday</td>
                        <td>6:00 AM – 8:00 PM</td>
                    </tr>
                </tbody>
            </table>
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

</body>
</html>
