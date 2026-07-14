<?php
// menu.php - Interactive Bakery Menu
$page_title = "Our Fresh Menu";
require_once __DIR__ . '/includes/header.php';

// Fetch all menu items from database
$menu_items = [];
$categories = ['bread' => 'Fresh Breads', 'pastry' => 'Sweet Pastries', 'cake' => 'Celebration Cakes', 'beverage' => 'Hot & Cold Drinks'];

if (db_is_connected()) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM menu_items ORDER BY FIELD(category, 'bread', 'pastry', 'cake', 'beverage'), name");
        $stmt->execute();
        $menu_items = $stmt->fetchAll();
    } catch (PDOException $e) {
        // Fallback handled in HTML render if query fails
    }
}
?>

<!-- Menu Main Header -->
<section class="about-hero" style="background-image: linear-gradient(rgba(44, 32, 21, 0.65), rgba(44, 32, 21, 0.65)), url('https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1200&q=80');" aria-label="Menu Header">
    <div class="container">
        <h1>Our Fresh Menu</h1>
        <p>Baked Daily with Love and Organic Ingredients</p>
    </div>
</section>

<!-- Menu Listing Section -->
<section class="section menu-section" aria-label="Bakery Offerings">
    <div class="container">
        <!-- Interactive Controls (Filter & Search) -->
        <div class="menu-controls">
            <!-- Category Filter Pills -->
            <div class="menu-filters">
                <button class="filter-btn active" data-filter="all">All Items</button>
                <button class="filter-btn" data-filter="bread">Breads</button>
                <button class="filter-btn" data-filter="pastry">Pastries</button>
                <button class="filter-btn" data-filter="cake">Cakes</button>
                <button class="filter-btn" data-filter="beverage">Drinks</button>
            </div>
            
            <!-- Real-time Search Input -->
            <div class="menu-search">
                <input type="text" id="menuSearch" placeholder="Search menu bakes..." aria-label="Search menu items">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>
        </div>
        
        <!-- Menu Items Grid -->
        <div class="menu-grid" id="menuGrid">
            <?php if (!empty($menu_items)): ?>
                <?php foreach ($menu_items as $item): ?>
                    <article class="menu-card" data-category="<?php echo htmlspecialchars($item['category']); ?>">
                        <div class="menu-img-container">
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" loading="lazy">
                        </div>
                        <div class="menu-body">
                            <span class="badge" style="background-color: var(--border-warm); color: var(--primary-light); align-self: flex-start; margin-bottom: 8px;">
                                <?php echo htmlspecialchars($categories[$item['category']]); ?>
                            </span>
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="menu-footer">
                                <span class="menu-price">£<?php echo number_format($item['price'], 2); ?></span>
                                <button class="btn btn-primary btn-sm add-cart-btn" 
                                        data-id="<?php echo $item['id']; ?>"
                                        onclick="addToCart('<?php echo $item['id']; ?>', '<?php echo addslashes($item['name']); ?>', '<?php echo $item['price']; ?>', '<?php echo $item['image_url']; ?>')">
                                    <i class="fa-solid fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Hardcoded static list in case of db failure -->
                <div class="cart-empty-msg" style="grid-column: 1 / -1; text-align: center; padding: 50px;">
                    <i class="fa-solid fa-triangle-exclamation" style="font-size:3rem; color:var(--secondary); margin-bottom:15px;"></i>
                    <h3>Could not connect to the menu database.</h3>
                    <p>Please check your configuration or run <a href="database_setup.php" style="text-decoration:underline;">database_setup.php</a> to set up the DB tables.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="section" style="background-color: #FAF4EB; text-align: center; padding: 60px 0;">
    <div class="container">
        <h3>Special Dietary Requirements?</h3>
        <p style="max-width: 600px; margin: 15px auto 25px; font-size: 0.95rem;">
            Many of our breads are naturally vegan, and we offer gluten-conscious sweet items baked in separate shifts. Reach out to our bakers if you have specific allergy concerns.
        </p>
        <a href="contact.php" class="btn btn-outline">Ask Our Bakers</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
