<?php
// footer.php - Baker Best Bakery Global Footer
?>
    <!-- Footer Section -->
    <footer class="main-footer">
        <div class="footer-top">
            <div class="footer-container">
                <!-- Column 1: Brand Info -->
                <div class="footer-col brand-col">
                    <a href="index.php" class="footer-logo">
                        <i class="fa-solid fa-wheat-awn logo-icon"></i>
                        <span>Baker Best</span>
                    </a>
                    <p class="brand-desc">
                        Crafting warmth, memory, and artisan excellence into every loaf. Family-owned, organic, and baked fresh daily in the heart of our community.
                    </p>
                    <div class="social-links">
                        <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="https://pinterest.com" target="_blank" rel="noopener noreferrer" aria-label="Pinterest"><i class="fa-brands fa-pinterest-p"></i></a>
                        <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
                    </div>
                </div>

                <!-- Column 2: Quick Links -->
                <div class="footer-col links-col">
                    <h3>Explore</h3>
                    <ul>
                        <li><a href="index.php"><i class="fa-solid fa-chevron-right"></i> Home</a></li>
                        <li><a href="about.php"><i class="fa-solid fa-chevron-right"></i> About Us</a></li>
                        <li><a href="menu.php"><i class="fa-solid fa-chevron-right"></i> Our Menu</a></li>
                        <li><a href="gallery.php"><i class="fa-solid fa-chevron-right"></i> Gallery</a></li>
                        <li><a href="order.php"><i class="fa-solid fa-chevron-right"></i> Order Online</a></li>
                        <li><a href="contact.php"><i class="fa-solid fa-chevron-right"></i> Contact Us</a></li>
                    </ul>
                </div>

                <!-- Column 3: Hours -->
                <div class="footer-col hours-col">
                    <h3>Baking Hours</h3>
                    <ul class="hours-list">
                        <li><span>Monday - Friday</span> <span>6:00 AM - 6:00 PM</span></li>
                        <li><span>Saturday</span> <span>7:00 AM - 4:00 PM</span></li>
                        <li><span>Sunday</span> <span>8:00 AM - 2:00 PM</span></li>
                        <li class="holiday-note">* Holiday schedules may vary</li>
                    </ul>
                </div>

                <!-- Column 4: Newsletter -->
                <div class="footer-col newsletter-col">
                    <h3>Warm Offers In Your Inbox</h3>
                    <p>Subscribe to receive recipes, fresh batch notifications, and exclusive local offers.</p>
                    <form class="newsletter-form" id="newsletterForm" onsubmit="event.preventDefault(); alert('Thank you for subscribing to our fresh newsletter!'); this.reset();">
                        <input type="email" placeholder="Your Email Address" required aria-label="Newsletter email">
                        <button type="submit" aria-label="Subscribe"><i class="fa-solid fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div class="footer-bottom-container">
                <p>&copy; <?php echo date('Y'); ?> Baker Best Bakery. All rights reserved. Created for BTEC HN Computing Assessment.</p>
                <div class="footer-legal">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Main JavaScript File -->
    <script src="assets/js/main.js"></script>
</body>
</html>
