<?php
// order.php - Order Online & Cart System
$page_title = "Checkout Order Online";
require_once __DIR__ . '/includes/db_connect.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$order_saved = false;
$order_number = 0;
$errors = [];

// Handle Checkout Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    // 1. Sanitize Inputs
    $customer_name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS);
    $customer_email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $customer_phone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS);
    $order_type = filter_input(INPUT_POST, 'order_type', FILTER_DEFAULT);
    $pickup_delivery_time = filter_input(INPUT_POST, 'pickup_delivery_time', FILTER_SANITIZE_SPECIAL_CHARS);
    $address = filter_input(INPUT_POST, 'address', FILTER_SANITIZE_SPECIAL_CHARS);
    $special_notes = filter_input(INPUT_POST, 'special_notes', FILTER_SANITIZE_SPECIAL_CHARS);
    $order_items = $_POST['order_items_data']; // JSON string from client
    $total_price = filter_input(INPUT_POST, 'order_total_price', FILTER_VALIDATE_FLOAT);

    // 2. Validate Inputs
    if (empty($customer_name)) $errors[] = "Customer name is required.";
    if (!$customer_email) $errors[] = "A valid email address is required.";
    if (empty($customer_phone)) $errors[] = "Phone number is required for updates.";
    if (!in_array($order_type, ['pickup', 'delivery'])) $errors[] = "Please select a valid order type.";
    if (empty($pickup_delivery_time)) $errors[] = "Please specify a preferred pickup or delivery time.";
    if ($order_type === 'delivery' && empty($address)) $errors[] = "Delivery address is required.";
    
    // Validate items JSON
    $decoded_items = json_decode($order_items, true);
    if (empty($decoded_items)) {
        $errors[] = "Your cart is empty. Please add items from the menu first.";
    }
    
    if (empty($errors)) {
        if (db_is_connected()) {
            try {
                // 3. Save to database using parameterized query (SQL Injection Prevention)
                $sql = "INSERT INTO orders (customer_name, customer_email, customer_phone, order_type, pickup_delivery_time, address, special_notes, order_items, total_price) 
                        VALUES (:name, :email, :phone, :order_type, :time, :address, :notes, :items, :total)";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':name' => $customer_name,
                    ':email' => $customer_email,
                    ':phone' => $customer_phone,
                    ':order_type' => $order_type,
                    ':time' => $pickup_delivery_time,
                    ':address' => ($order_type === 'pickup') ? NULL : $address,
                    ':notes' => $special_notes,
                    ':items' => $order_items,
                    ':total' => $total_price
                ]);
                
                // Store order ID in session for success screen display (Post-Redirect-Get pattern)
                $_SESSION['last_order_id'] = $pdo->lastInsertId();
                $_SESSION['last_order_name'] = $customer_name;
                $_SESSION['last_order_type'] = $order_type;
                $_SESSION['order_success'] = true;
                
                header("Location: order.php");
                exit();
            } catch (PDOException $e) {
                $errors[] = "Database error: Could not complete your order. " . $e->getMessage();
            }
        } else {
            $errors[] = "No database connection available. Cannot submit order.";
        }
    }
}

// Check if redirected from a successful order
if (isset($_SESSION['order_success']) && $_SESSION['order_success'] === true) {
    $order_saved = true;
    $order_number = $_SESSION['last_order_id'];
    $customer_name = $_SESSION['last_order_name'];
    $order_type = $_SESSION['last_order_type'];
    
    // Clear session variable
    unset($_SESSION['order_success']);
    unset($_SESSION['last_order_id']);
    unset($_SESSION['last_order_name']);
    unset($_SESSION['last_order_type']);
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Order Hero Header -->
<section class="about-hero" style="background-image: linear-gradient(rgba(44, 32, 21, 0.6), rgba(44, 32, 21, 0.6)), url('https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=1200&q=80');" aria-label="Order Header">
    <div class="container">
        <h1>Order Online</h1>
        <p>Freshly baked goods delivered straight to your door or ready for pickup</p>
    </div>
</section>

<!-- Order Form & Cart Split Layout -->
<section class="section order-section" aria-label="Order Processing">
    <div class="container">
        
        <!-- Display validation errors, if any -->
        <?php if (!empty($errors)): ?>
            <div class="form-success-banner" style="background-color:rgba(231, 76, 60, 0.15); border-color:#E74C3C; color:#C0392B;">
                <i class="fa-solid fa-circle-xmark"></i>
                <div>
                    <strong>Please correct the following errors:</strong>
                    <ul style="margin-top: 5px; padding-left: 20px; list-style-type: square;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <div class="order-layout">
            
            <!-- Left Side: Checkout Form Details -->
            <main class="order-main">
                <form class="checkout-card" id="checkoutForm" action="order.php" method="POST">
                    <h3>Billing & Delivery Details</h3>
                    
                    <!-- Hidden fields updated by JS cart renderer -->
                    <input type="hidden" name="order_items_data" id="orderItemsData" value="">
                    <input type="hidden" name="order_total_price" id="orderTotalPrice" value="0.00">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" name="name" id="name" placeholder="John Doe" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" name="email" id="email" placeholder="john@example.com" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" name="phone" id="phone" placeholder="07123 456789" required>
                        </div>
                        <div class="form-group">
                            <label for="orderType">Order Type *</label>
                            <select name="order_type" id="orderType" required>
                                <option value="pickup">Store Pickup (Free)</option>
                                <option value="delivery">Local Delivery (£2.50)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="pickup_delivery_time">Preferred Time *</label>
                        <input type="datetime-local" name="pickup_delivery_time" id="pickup_delivery_time" required>
                    </div>
                    
                    <!-- Conditional Address Field (shown for delivery type) -->
                    <div class="form-group address-group" id="addressGroup">
                        <label for="address">Delivery Address *</label>
                        <textarea name="address" id="address" rows="3" placeholder="Enter street name, house number, town and postcode"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="special_notes">Special Baking Instructions / Notes</label>
                        <textarea name="special_notes" id="special_notes" rows="3" placeholder="Any allergies, delivery instructions, or custom requests..."></textarea>
                    </div>
                    
                    <button type="submit" name="place_order" id="placeOrderBtn" class="btn btn-primary" style="width: 100%; border-radius: 6px;">
                        <i class="fa-solid fa-lock"></i> Place Secure Order
                    </button>
                </form>
            </main>

            <!-- Right Side: Shopping Cart Summary Panel -->
            <aside class="order-sidebar">
                <div class="cart-panel">
                    <div class="cart-title">
                        <h3>Your Basket</h3>
                        <i class="fa-solid fa-basket-shopping" style="color:var(--secondary);"></i>
                    </div>
                    
                    <!-- Dynamic Cart Item Area (filled by main.js) -->
                    <div class="cart-items-container" id="cartItemsContainer">
                        <!-- Dynamic items loaded here -->
                    </div>
                    
                    <div class="cart-summary">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span id="cartSubtotal">£0.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Packaging & Processing</span>
                            <span style="color:#6A8D73; font-weight:500;">FREE</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total Due</span>
                            <span id="cartTotal">£0.00</span>
                        </div>
                    </div>
                </div>
            </aside>
            
        </div>
    </div>
</section>

<!-- Success Order Modal (Receipt Screen) -->
<?php if ($order_saved): ?>
    <div class="order-modal" id="successModal" style="display: flex;">
        <div class="order-modal-card">
            <div class="success-icon"><i class="fa-solid fa-circle-check"></i></div>
            <h2>Order Placed Successfully!</h2>
            <p>Thank you for shopping with **Baker Best**, <strong><?php echo htmlspecialchars($customer_name); ?></strong>!</p>
            <div style="background-color:var(--bg-cream); padding:20px; border-radius: var(--radius-md); margin-bottom: 25px; border:1px solid var(--border-warm); text-align:left;">
                <p style="margin-bottom:8px;"><strong>Order ID:</strong> #<?php echo $order_number; ?></p>
                <p style="margin-bottom:8px;"><strong>Method:</strong> <?php echo ($order_type === 'pickup') ? 'In-Store Pickup' : 'Local Delivery'; ?></p>
                <p style="margin-bottom:0;">We have received your request and our bakers are preparing your fresh batch. A details receipt has been sent to your email.</p>
            </div>
            <button class="btn btn-secondary" onclick="document.getElementById('successModal').style.display='none';" style="width: 100%;">Continue Browsing</button>
        </div>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
