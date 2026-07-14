<?php
// gallery.php - Bakery Photo Gallery & Mock Instagram Feed
$page_title = "Gallery & Socials";
require_once __DIR__ . '/includes/header.php';
?>

<!-- Gallery Header -->
<section class="about-hero" style="background-image: linear-gradient(rgba(44, 32, 21, 0.6), rgba(44, 32, 21, 0.6)), url('https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1200&q=80');" aria-label="Gallery Header">
    <div class="container">
        <h1>Bakery Gallery</h1>
        <p>A Visual Taste of Our Daily Craft</p>
    </div>
</section>

<!-- Photo Gallery Section -->
<section class="section gallery-section" aria-label="Bakery Photos">
    <div class="container">
        <!-- Gallery Filter Buttons -->
        <div class="menu-filters" style="justify-content: center; margin-bottom: 45px;">
            <button class="filter-btn active" data-filter="all">Show All</button>
            <button class="filter-btn" data-filter="product">Our Products</button>
            <button class="filter-btn" data-filter="process">Behind the Scenes</button>
            <button class="filter-btn" data-filter="cafe">Our Café</button>
        </div>
        
        <!-- Gallery Grid -->
        <div class="gallery-grid">
            <!-- Item 1 (Product) -->
            <div class="gallery-item" data-category="product">
                <img src="https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=600&q=80" alt="Fresh Artisanal Sourdough Breads" loading="lazy">
                <div class="gallery-overlay">
                    <h4>Artisanal Sourdough</h4>
                    <p>Products</p>
                </div>
            </div>
            
            <!-- Item 2 (Process) -->
            <div class="gallery-item" data-category="process">
                <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80" alt="Kneading Sourdough Flour" loading="lazy">
                <div class="gallery-overlay">
                    <h4>Kneading the Dough</h4>
                    <p>Behind the Scenes</p>
                </div>
            </div>
            
            <!-- Item 3 (Product) -->
            <div class="gallery-item" data-category="product">
                <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=600&q=80" alt="Freshly Baked Butter Croissants" loading="lazy">
                <div class="gallery-overlay">
                    <h4>Butter Croissants</h4>
                    <p>Products</p>
                </div>
            </div>
            
            <!-- Item 4 (Cafe) -->
            <div class="gallery-item" data-category="cafe">
                <img src="https://images.unsplash.com/photo-1517433456452-f9633a875f6f?auto=format&fit=crop&w=600&q=80" alt="Bakery Cafe Interior View" loading="lazy">
                <div class="gallery-overlay">
                    <h4>Morning Café Ambience</h4>
                    <p>Our Café</p>
                </div>
            </div>
            
            <!-- Item 5 (Product) -->
            <div class="gallery-item" data-category="product">
                <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=600&q=80" alt="Raspberry Macaron Celebration Cake" loading="lazy">
                <div class="gallery-overlay">
                    <h4>Macaron Layer Cake</h4>
                    <p>Products</p>
                </div>
            </div>
            
            <!-- Item 6 (Process) -->
            <div class="gallery-item" data-category="process">
                <img src="https://images.unsplash.com/photo-1581299894007-aaa50297cf16?auto=format&fit=crop&w=600&q=80" alt="Elena Glazing Fruit Tarts" loading="lazy">
                <div class="gallery-overlay">
                    <h4>Glazing Fresh Tarts</h4>
                    <p>Behind the Scenes</p>
                </div>
            </div>
            
            <!-- Item 7 (Cafe) -->
            <div class="gallery-item" data-category="cafe">
                <img src="https://images.unsplash.com/photo-1577968897966-3d4325b36b61?auto=format&fit=crop&w=600&q=80" alt="Hot Flat White Coffee" loading="lazy">
                <div class="gallery-overlay">
                    <h4>Flat White Latte Art</h4>
                    <p>Our Café</p>
                </div>
            </div>
            
            <!-- Item 8 (Product) -->
            <div class="gallery-item" data-category="product">
                <img src="https://images.unsplash.com/photo-1589415477580-acc211b5e52f?auto=format&fit=crop&w=600&q=80" alt="Multigrain Loaf Slices" loading="lazy">
                <div class="gallery-overlay">
                    <h4>Multigrain Harvest Loaf</h4>
                    <p>Products</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Image Preview">
    <div class="lightbox-content">
        <button class="lightbox-close" id="lightboxClose" aria-label="Close Lightbox">&times;</button>
        <img id="lightboxImg" src="" alt="Zoomed view">
        <div class="lightbox-caption" id="lightboxCaption"></div>
    </div>
</div>

<!-- Mock Instagram Feed Section -->
<section class="section instagram-feed-section" style="background-color: #FAF8F5;" aria-label="Social Feed">
    <div class="container">
        <div class="section-title">
            <span class="subtitle">Social Corner</span>
            <h2>Follow Us On Instagram</h2>
        </div>
        
        <!-- Instagram Profile Block -->
        <div class="instagram-header">
            <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=150&q=80" alt="Baker Best Profile Photo" class="insta-avatar">
            <div>
                <div class="insta-handle">@bakerbest_artisan</div>
                <div class="insta-sub">Sweet crumbs, slow fermentation, local deliveries.</div>
            </div>
        </div>
        
        <!-- Instagram Grid -->
        <div class="instagram-grid">
            <!-- Feed Item 1 -->
            <div class="instagram-item">
                <img src="https://images.unsplash.com/photo-1549931319-a545dcf3bc73?auto=format&fit=crop&w=400&q=80" alt="Instagram Post 1" loading="lazy">
                <div class="insta-overlay">
                    <span><i class="fa-solid fa-heart"></i> 142</span>
                    <span><i class="fa-solid fa-comment"></i> 18</span>
                </div>
            </div>
            
            <!-- Feed Item 2 -->
            <div class="instagram-item">
                <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=400&q=80" alt="Instagram Post 2" loading="lazy">
                <div class="insta-overlay">
                    <span><i class="fa-solid fa-heart"></i> 256</span>
                    <span><i class="fa-solid fa-comment"></i> 32</span>
                </div>
            </div>
            
            <!-- Feed Item 3 -->
            <div class="instagram-item">
                <img src="https://images.unsplash.com/photo-1589415477580-acc211b5e52f?auto=format&fit=crop&w=400&q=80" alt="Instagram Post 3" loading="lazy">
                <div class="insta-overlay">
                    <span><i class="fa-solid fa-heart"></i> 189</span>
                    <span><i class="fa-solid fa-comment"></i> 12</span>
                </div>
            </div>
            
            <!-- Feed Item 4 -->
            <div class="instagram-item">
                <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=400&q=80" alt="Instagram Post 4" loading="lazy">
                <div class="insta-overlay">
                    <span><i class="fa-solid fa-heart"></i> 312</span>
                    <span><i class="fa-solid fa-comment"></i> 24</span>
                </div>
            </div>
            
            <!-- Feed Item 5 -->
            <div class="instagram-item">
                <img src="https://images.unsplash.com/photo-1577968897966-3d4325b36b61?auto=format&fit=crop&w=400&q=80" alt="Instagram Post 5" loading="lazy">
                <div class="insta-overlay">
                    <span><i class="fa-solid fa-heart"></i> 98</span>
                    <span><i class="fa-solid fa-comment"></i> 8</span>
                </div>
            </div>
            
            <!-- Feed Item 6 -->
            <div class="instagram-item">
                <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=400&q=80" alt="Instagram Post 6" loading="lazy">
                <div class="insta-overlay">
                    <span><i class="fa-solid fa-heart"></i> 421</span>
                    <span><i class="fa-solid fa-comment"></i> 55</span>
                </div>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 40px;">
            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                <i class="fa-brands fa-instagram"></i> View Profile on Instagram
            </a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
