<?php
// header.php - Baker Best Bakery Global Header
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db_connect.php';

// Active page helper
$current_page = basename($_SERVER['PHP_SELF']);
function is_active($page, $current) {
    return ($page === $current) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Baker Best is a family-owned artisan bakery specializing in fresh, organic sourdough bread, traditional pastries, and custom cakes. Visit us today!">
    <meta name="keywords" content="bakery, artisan bread, sourdough, pastries, cakes, organic, Baker Best, town bakery">
    <meta name="author" content="SweetByte Designs">
    
    <!-- Open Graph Meta for Social Media -->
    <meta property="og:title" content="<?php echo isset($page_title) ? $page_title . " | Baker Best" : "Baker Best | Artisan Bakery"; ?>">
    <meta property="og:description" content="Savour the warmth of handmade artisan bread and pastries baked fresh daily.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="http://localhost/">
    
    <title><?php echo isset($page_title) ? $page_title . " | Baker Best" : "Baker Best | Artisan Bakery"; ?></title>
    
    <!-- Google Fonts: Caveat (Handwritten), Playfair Display (Serif Headings), Poppins (Body Sans) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,300;0,400;0,500;0,600;0,700&display=swap" rel="stylesheet">
    
    <!-- FontAwesome CDN for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Style Sheets -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Header Navigation -->
    <header class="main-header">
        <div class="header-container">
            <!-- Brand Logo -->
            <a href="index.php" class="logo">
                <i class="fa-solid fa-wheat-awn logo-icon"></i>
                <div class="logo-text">
                    <span class="logo-title">Baker Best</span>
                    <span class="logo-subtitle">Artisan Bakery</span>
                </div>
            </a>
            
            <!-- Desktop Navigation Links -->
            <nav class="nav-menu" id="navMenu">
                <ul class="nav-list">
                    <li><a href="index.php" class="nav-link <?php echo is_active('index.php', $current_page); ?>">Home</a></li>
                    <li><a href="about.php" class="nav-link <?php echo is_active('about.php', $current_page); ?>">About Us</a></li>
                    <li><a href="menu.php" class="nav-link <?php echo is_active('menu.php', $current_page); ?>">Menu</a></li>
                    <li><a href="gallery.php" class="nav-link <?php echo is_active('gallery.php', $current_page); ?>">Gallery</a></li>
                    <li><a href="order.php" class="nav-link <?php echo is_active('order.php', $current_page); ?>">Order Online</a></li>
                    <li><a href="contact.php" class="nav-link <?php echo is_active('contact.php', $current_page); ?>">Contact Us</a></li>
                </ul>
            </nav>

            <!-- Utility Controls (Cart / Mobile Hamburger) -->
            <div class="header-utilities">
                <!-- Floating/Inline Cart Quick Indicator -->
                <a href="order.php" class="cart-btn" aria-label="View Shopping Cart">
                    <i class="fa-solid fa-shopping-basket"></i>
                    <span class="cart-badge" id="cartCount">0</span>
                </a>
                
                <!-- Hamburger Button -->
                <button class="mobile-nav-toggle" id="mobileToggle" aria-label="Toggle Navigation Menu">
                    <span class="bar"></span>
                    <span class="bar"></span>
                    <span class="bar"></span>
                </button>
            </div>
        </div>
    </header>

    <!-- Banner Info / Connection Notification (Soft toast alert if DB falls back to SQLite) -->
    <?php if (isset($db_type) && $db_type === 'sqlite'): ?>
        <div class="db-notice" id="dbNotice">
            <div class="db-notice-content">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>MySQL server offline. SQLite active as local fallback. All features remain fully functional.</span>
            </div>
            <button class="db-notice-close" onclick="document.getElementById('dbNotice').style.display='none';">&times;</button>
        </div>
    <?php endif; ?>
