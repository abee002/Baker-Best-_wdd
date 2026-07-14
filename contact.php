<?php
// contact.php - Contact Us with Form and Interactive Hours
$page_title = "Contact Us";
require_once __DIR__ . '/includes/db_connect.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$message_sent = false;
$errors = [];

// Handle Contact Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS);
    
    if (empty($name)) $errors[] = "Please provide your name.";
    if (!$email) $errors[] = "Please provide a valid email address.";
    if (empty($subject)) $errors[] = "Please specify a subject.";
    if (empty($message)) $errors[] = "Please enter your message.";
    
    if (empty($errors)) {
        if (db_is_connected()) {
            try {
                // Save to database
                $sql = "INSERT INTO messages (name, email, subject, message) VALUES (:name, :email, :subject, :message)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':subject' => $subject,
                    ':message' => $message
                ]);
                
                $message_sent = true;
            } catch (PDOException $e) {
                $errors[] = "Database error: Failed to save message. " . $e->getMessage();
            }
        } else {
            $errors[] = "Database offline. Unable to process message.";
        }
    }
}

// Calculate open/closed status based on UK timezone
date_default_timezone_set('Europe/London');
$current_day = date('l'); // Monday, Tuesday etc.
$current_time = date('H:i'); // 14:30
$is_open = false;

switch ($current_day) {
    case 'Saturday':
        $is_open = ($current_time >= '07:00' && $current_time <= '16:00');
        $today_hours = "7:00 AM - 4:00 PM";
        break;
    case 'Sunday':
        $is_open = ($current_time >= '08:00' && $current_time <= '14:00');
        $today_hours = "8:00 AM - 2:00 PM";
        break;
    default: // Weekdays
        $is_open = ($current_time >= '06:00' && $current_time <= '18:00');
        $today_hours = "6:00 AM - 6:00 PM";
        break;
}
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>

<!-- Contact Hero -->
<section class="about-hero" style="background-image: linear-gradient(rgba(44, 32, 21, 0.65), rgba(44, 32, 21, 0.65)), url('https://images.unsplash.com/photo-1517433456452-f9633a875f6f?auto=format&fit=crop&w=1200&q=80');" aria-label="Contact Header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>Get in touch or visit our warm storefront</p>
    </div>
</section>

<!-- Contact Form and Maps Section -->
<section class="section contact-section" aria-label="Contact Channels">
    <div class="container">
        
        <!-- Display form status banners -->
        <?php if ($message_sent): ?>
            <div class="form-success-banner">
                <i class="fa-solid fa-circle-check" style="font-size:1.4rem;"></i>
                <div>
                    <strong>Message sent successfully!</strong>
                    <p>Thank you for reaching out. A baking assistant will review your query and reply shortly.</p>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($errors)): ?>
            <div class="form-success-banner" style="background-color:rgba(231, 76, 60, 0.15); border-color:#E74C3C; color:#C0392B;">
                <i class="fa-solid fa-circle-xmark"></i>
                <div>
                    <strong>Message failed to send:</strong>
                    <ul style="margin-top: 5px; padding-left: 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <div class="contact-layout">
            
            <!-- Left Column: Business Info & Embedded Map -->
            <main class="contact-info-panel">
                <div class="section-title" style="text-align: left; margin-bottom: 30px;">
                    <span class="subtitle" style="text-align: left;">Visit Us</span>
                    <h2>Bakery Location</h2>
                </div>
                
                <div class="contact-info-list">
                    <!-- Address Info -->
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fa-solid fa-location-dot"></i></div>
                        <div class="contact-info-text">
                            <h4>Bakery Address</h4>
                            <p>12 High Street, Town Centre, UK</p>
                        </div>
                    </div>
                    
                    <!-- Hours Info with Dynamic Open Status -->
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fa-solid fa-clock"></i></div>
                        <div class="contact-info-text">
                            <h4>Opening Hours</h4>
                            <p>Today (<?php echo $current_day; ?>): <?php echo $today_hours; ?></p>
                            <?php if ($is_open): ?>
                                <span class="open-badge"><i class="fa-solid fa-circle-play"></i> Open Now</span>
                            <?php else: ?>
                                <span class="closed-badge"><i class="fa-solid fa-circle-pause"></i> Closed</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Phone Info -->
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fa-solid fa-phone"></i></div>
                        <div class="contact-info-text">
                            <h4>Telephone</h4>
                            <p>+44 1234 567890</p>
                        </div>
                    </div>
                    
                    <!-- Email Info -->
                    <div class="contact-info-item">
                        <div class="contact-info-icon"><i class="fa-solid fa-envelope"></i></div>
                        <div class="contact-info-text">
                            <h4>Email Channel</h4>
                            <p>hello@bakerbestbakery.co.uk</p>
                        </div>
                    </div>
                </div>
                
                <!-- Google Maps Embed -->
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2436.425835928643!2d-1.2577263842323315!3d52.37087787978696!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x48773ed0214a1c5d%3A0xc47e30d1704e57bf!2sHigh%20St%2C%20Rugby!5e0!3m2!1sen!2suk!4v1620000000000!5m2!1sen!2suk" 
                        allowfullscreen="" 
                        loading="lazy"
                        title="Baker Best Bakery Google Maps Location">
                    </iframe>
                </div>
            </main>
            
            <!-- Right Column: Interactive Contact Form -->
            <aside class="contact-form-panel">
                <div class="section-title" style="text-align: left; margin-bottom: 30px;">
                    <span class="subtitle" style="text-align: left;">Say Hello</span>
                    <h2>Send a Message</h2>
                </div>
                
                <form action="contact.php" method="POST">
                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" name="name" id="name" placeholder="John Doe" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" name="email" id="email" placeholder="john@example.com" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Subject *</label>
                        <input type="text" name="subject" id="subject" placeholder="Catering, workshop, general query..." required>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Your Message *</label>
                        <textarea name="message" id="message" rows="5" placeholder="Type your message details here..." required></textarea>
                    </div>
                    
                    <button type="submit" name="send_message" class="btn btn-primary" style="width:100%; border-radius: 6px;">
                        <i class="fa-solid fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </aside>
            
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
