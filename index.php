<?php
// index.php - Baker Best Bakery Homepage
$page_title = "Artisan Bakery & Cafe";
require_once __DIR__ . '/includes/header.php';

// Fetch featured menu items from database
$featured_items = [];
if (db_is_connected()) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE is_featured = 1 LIMIT 3");
        $stmt->execute();
        $featured_items = $stmt->fetchAll();
    } catch (PDOException $e) {
        // Log error silently, fallback to empty array
    }
}
?>

<!-- Hero Slider Section -->
<section class="hero-slider" aria-label="Welcome Slider">
    <!-- Slide 1 -->
    <div class="slide active" style="background-image: url('https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=1600&q=80');">
        <div class="hero-content">
            <span class="hero-tagline">Crafted with Warmth</span>
            <h1>Baker Best Artisan Bakery</h1>
            <p>Savour the taste of hand-kneaded, slow-fermented organic breads and golden croissants baked fresh every single morning.</p>
            <div class="hero-actions">
                <a href="menu.php" class="btn btn-secondary">Explore Menu</a>
                <a href="order.php" class="btn btn-outline" style="color:#FFF; border-color:#FFF;">Order Online</a>
            </div>
        </div>
    </div>
    <!-- Slide 2 -->
    <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=1600&q=80');">
        <div class="hero-content">
            <span class="hero-tagline">100% Organic Ingredients</span>
            <h1>Artisan French Pastries</h1>
            <p>Golden, flaky croissants, danishes, and pastries rolled in fresh local butter and baked to crispy perfection.</p>
            <div class="hero-actions">
                <a href="menu.php" class="btn btn-secondary">View Pastries</a>
                <a href="order.php" class="btn btn-outline" style="color:#FFF; border-color:#FFF;">Order Now</a>
            </div>
        </div>
    </div>
    <!-- Slide 3 -->
    <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1517433456452-f9633a875f6f?auto=format&fit=crop&w=1600&q=80');">
        <div class="hero-content">
            <span class="hero-tagline">Cozy Cafe Vibes</span>
            <h1>Fresh Coffee & Sweet Bakes</h1>
            <p>Pair your favourite artisanal pastry with a premium cup of locally roasted, organic espresso coffee.</p>
            <div class="hero-actions">
                <a href="contact.php" class="btn btn-secondary">Visit Us Today</a>
                <a href="menu.php" class="btn btn-outline" style="color:#FFF; border-color:#FFF;">Cafe Menu</a>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us / Features Section -->
<section class="section features-section" aria-label="Why Choose Baker Best">
    <div class="container">
        <div class="section-title">
            <span class="subtitle">Artisan Tradition</span>
            <h2>Why Choose Baker Best?</h2>
        </div>
        
        <div class="features-grid">
            <!-- Feature 1 -->
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-wheat-awn"></i></div>
                <h3>Slow-Fermented Flour</h3>
                <p>Our breads are fermented for up to 36 hours using natural wild yeast cultures to guarantee easy digestion and deep rustic flavour.</p>
            </div>
            <!-- Feature 2 -->
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-heart-pulse"></i></div>
                <h3>100% Organic & Local</h3>
                <p>We source stoneground heritage grains directly from local mills and use only organic, clean dairy without additives or preservatives.</p>
            </div>
            <!-- Feature 3 -->
            <div class="feature-card">
                <div class="feature-icon"><i class="fa-solid fa-clock"></i></div>
                <h3>Baked Fresh Daily</h3>
                <p>Our baking cycle starts at 3:00 AM, ensuring that when our doors open at dawn, you are greeted by warm, aromatic loaves.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Bakes Section -->
<section class="section featured-items-section" style="background-color: #FAF8F5;" aria-label="Featured Items">
    <div class="container">
        <div class="section-title">
            <span class="subtitle">Chef's Recommendations</span>
            <h2>Today's Fresh Batch</h2>
        </div>
        
        <div class="featured-items-grid">
            <?php if (!empty($featured_items)): ?>
                <?php foreach ($featured_items as $item): ?>
                    <article class="featured-card">
                        <div class="featured-img-container">
                            <span class="badge featured-badge badge-featured">Featured</span>
                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                        </div>
                        <div class="featured-info">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p><?php echo htmlspecialchars($item['description']); ?></p>
                            <div class="featured-footer">
                                <span class="featured-price">£<?php echo number_format($item['price'], 2); ?></span>
                                <button class="btn btn-secondary btn-sm add-cart-btn" 
                                        data-id="<?php echo $item['id']; ?>"
                                        onclick="addToCart('<?php echo $item['id']; ?>', '<?php echo addslashes($item['name']); ?>', '<?php echo $item['price']; ?>', '<?php echo $item['image_url']; ?>')">
                                    <i class="fa-solid fa-cart-plus"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Hardcoded fallback cards if DB query fails completely (e.g. no DB connected) -->
                <article class="featured-card">
                    <div class="featured-img-container">
                        <span class="badge featured-badge badge-featured">Featured</span>
                        <img src="https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=600&q=80" alt="Artisanal Sourdough">
                    </div>
                    <div class="featured-info">
                        <h3>Artisanal Sourdough Bread</h3>
                        <p>Our signature slow-fermented wild yeast sourdough. Perfectly crusty exterior with a light, airy, sour crumb.</p>
                        <div class="featured-footer">
                            <span class="featured-price">£5.50</span>
                            <a href="menu.php" class="btn btn-secondary">View Menu</a>
                        </div>
                    </div>
                </article>
                <article class="featured-card">
                    <div class="featured-img-container">
                        <span class="badge featured-badge badge-featured">Featured</span>
                        <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=600&q=80" alt="Butter Croissant">
                    </div>
                    <div class="featured-info">
                        <h3>Butter Croissant</h3>
                        <p>Crispy, flaky, layered pastries baked golden-brown. Made using traditional French folding methods and local butter.</p>
                        <div class="featured-footer">
                            <span class="featured-price">£3.50</span>
                            <a href="menu.php" class="btn btn-secondary">View Menu</a>
                        </div>
                    </div>
                </article>
                <article class="featured-card">
                    <div class="featured-img-container">
                        <span class="badge featured-badge badge-featured">Featured</span>
                        <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80" alt="Raspberry Macaron Cake">
                    </div>
                    <div class="featured-info">
                        <h3>Raspberry Macaron Cake</h3>
                        <p>Elegant cake with delicate layers of fresh almond macarons, organic sweet raspberry puree, and rose-water buttercream.</p>
                        <div class="featured-footer">
                            <span class="featured-price">£28.00</span>
                            <a href="menu.php" class="btn btn-secondary">View Menu</a>
                        </div>
                    </div>
                </article>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 50px;">
            <a href="menu.php" class="btn btn-outline">Browse Full Menu</a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section testimonials-section" aria-label="Customer Reviews">
    <div class="container">
        <div class="section-title">
            <span class="subtitle">Sweet Words</span>
            <h2>What Our Community Says</h2>
        </div>
        
        <div class="testimonial-container">
            <div class="testimonial-stars">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
            </div>
            <p class="testimonial-quote">
                "The sourdough from Baker Best has become an absolute staple in our household. It has the perfect crust and an amazing, deep flavour that you simply can't find in supermarket bread. The croissants are just like the ones in Paris!"
            </p>
            <div class="testimonial-author">
                - Sarah Jenkins, Local Resident & Food Blogger
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="section cta-banner" style="background-image: linear-gradient(rgba(44, 32, 21, 0.8), rgba(44, 32, 21, 0.8)), url('https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1200&q=80'); background-size:cover; background-position:center; text-align:center; color:#FFF;">
    <div class="container">
        <h2 style="color:#FFF; font-size:2.5rem; margin-bottom:20px;">Ready for Freshly Baked Goodness?</h2>
        <p style="color:var(--bg-cream); font-size:1.1rem; max-width:600px; margin:0 auto 30px;">
            Place your order online today for home delivery or pick up directly from our warm counter.
        </p>
        <a href="order.php" class="btn btn-secondary">Order Now for Pickup</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
