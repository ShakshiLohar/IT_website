<?php
ini_set("display_errors",1);
ini_set("display_startup_errors",1);
error_reporting(E_ALL);
require_once 'config.php';
$latestNotices = getActiveNotices(3); // Get top 3 notices for ticker
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Department - Government Polytechnic Gandhinagar</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>IT Department</h1>
                <p>Government Polytechnic, Gandhinagar</p>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="faculty.php">Faculty</a></li>
                <li><a href="facilities.php">Facilities</a></li>
                <li><a href="notices.php">Notices</a></li>
            </ul>
        </div>
    </nav>

    <!-- Notice Ticker -->
    <?php if (!empty($latestNotices)): ?>
    <div class="notice-ticker">
        <div class="container">
            <div class="ticker-label">📢 LATEST</div>
            <div class="ticker-content">
                <div class="ticker-wrapper">
                    <?php 
                    // Duplicate notices for seamless scroll
                    $allNotices = array_merge($latestNotices, $latestNotices);
                    foreach ($allNotices as $notice): 
                    ?>
                        <div class="ticker-item">
                            <a href="notices.php#notice-<?php echo $notice['id']; ?>">
                                <strong><?php echo htmlspecialchars($notice['title']); ?></strong> - 
                                <?php echo htmlspecialchars(substr($notice['description'], 0, 100)); ?>...
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <a href="notices.php" class="view-all-btn">View All</a>
        </div>
    </div>
    <?php endif; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h2>Welcome to IT Department</h2>
                <p>Developing technically proficient and ethically sound diploma engineers</p>
                <a href="about.php" class="btn btn-primary">Learn More</a>
            </div>
            <img src="gpg.png" alt="Polytechnic Logo" class="hero-image">
        </div>
    </section>

    <!-- Quick Stats -->
    <section class="quick-stats">
        <div class="container">
            <div class="stat-card">
                <h3>15+</h3>
                <p>Experienced Faculty</p>
            </div>
            <div class="stat-card">
                <h3>500+</h3>
                <p>Active Students</p>
            </div>
            <div class="stat-card">
                <h3>10+</h3>
                <p>Labs & Facilities</p>
            </div>
            <div class="stat-card">
                <h3>95%</h3>
                <p>Placement Rate</p>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="features">
        <div class="container">
            <h2>Why Choose Our Department?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <h3>Modern Infrastructure</h3>
                    <p>State-of-the-art labs and classrooms equipped with latest technology</p>
                </div>
                <div class="feature-card">
                    <h3>Expert Faculty</h3>
                    <p>Experienced teachers committed to student success and growth</p>
                </div>
                <div class="feature-card">
                    <h3>Industry Focused</h3>
                    <p>Curriculum aligned with current industry standards and practices</p>
                </div>
                <div class="feature-card">
                    <h3>Ethical Values</h3>
                    <p>Focus on developing professionals with strong moral character</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <p>Email: it@gpolyg.ac.in</p>
                    <p>Phone: +91-79-2327-5845</p>
                </div>
                <div class="footer-section">
                    <h3>Address</h3>
                    <p>Sector 26, Gandhinagar</p>
                    <p>Gujarat, India</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="about.php">About</a></li>
                        <li><a href="faculty.php">Faculty</a></li>
                        <li><a href="notices.php">Notices</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 IT Department, Government Polytechnic Gandhinagar.</p>
            </div>
        </div>
    </footer>
</body>
</html>