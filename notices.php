<?php
require_once 'config.php';
$allNotices = getActiveNotices(); // Get all active notices
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notices - IT Department</title>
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
            <li><a class="active" href="notices.php">Notices</a></li>
        </ul>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h2>Department Notices</h2>
        <p>Stay updated with the latest announcements, events, and important information</p>
    </div>
</section>

<!-- Notices Section -->
<section class="notices-section">
    <div class="container">
        <?php if (!empty($allNotices)): ?>
            <div class="notices-grid">
                <?php foreach ($allNotices as $notice): ?>
                    <div id="notice-<?php echo $notice['id']; ?>" class="notice-card <?php echo strtolower($notice['priority']); ?>">
                        <div class="notice-header">
                            <h3><?php echo htmlspecialchars($notice['title']); ?></h3>
                        </div>
                        
                        <div class="notice-meta">
                            <span class="notice-date">
                                <?php echo formatNoticeDate($notice['notice_date']); ?>
                            </span>
                            <span class="priority-badge priority-<?php echo strtolower($notice['priority']); ?>">
                                <?php echo ucfirst($notice['priority']); ?>
                            </span>
                        </div>
                        
                        <div class="notice-description">
                            <?php echo nl2br(htmlspecialchars($notice['description'])); ?>
                        </div>

                        <?php if (!empty($notice['attachment'])): ?>
                            <div style="margin-top: 1rem;">
                                <a href="uploads/<?php echo htmlspecialchars($notice['attachment']); ?>" 
                                   style="color: var(--primary); text-decoration: none; font-weight: 600;"
                                   target="_blank">
                                    📎 View Attachment
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-notices">
                <h3>No Notices Available</h3>
                <p>There are currently no active notices. Please check back later.</p>
            </div>
        <?php endif; ?>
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
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="faculty.php">Faculty</a></li>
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