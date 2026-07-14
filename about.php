<?php
// about.php - About Us Page for Baker Best Bakery
$page_title = "Our Story & Bakers";
require_once __DIR__ . '/includes/header.php';
?>

<!-- About Hero Section -->
<section class="about-hero" aria-label="About Us Header">
    <div class="container">
        <h1>Our Story</h1>
        <p>Tradition, Passion, and Flour</p>
    </div>
</section>

<!-- Our Story Details -->
<section class="section story-section" aria-label="Our History">
    <div class="container">
        <div class="story-block">
            <div class="story-img">
                <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=800&q=80" alt="Baker kneading sourdough dough">
            </div>
            <div class="story-content">
                <span class="subtitle" style="font-family:var(--font-handwritten); font-size:1.8rem; color:var(--secondary);">Handmade Heritage</span>
                <h3 style="margin-top: 5px;">From a Small Brick Oven to Your Table</h3>
                <p>
                    Established in 2012, **Baker Best** started with nothing but a single wood-fired brick oven and a passion for real, wholesome bread. Founded by Thomas Miller, a third-generation baker, our mission has always been simple: to bring the honest craft of artisan baking back to our local community.
                </p>
                <p>
                    We reject industrial shortcuts. You won't find artificial additives, dough conditioners, or chemical rising agents in our kitchen. We respect the natural fermentation process, using only stoneground flours, clean water, sea salt, and our beloved wild-yeast sourdough starter, which has been nurtured daily for over 15 years.
                </p>
            </div>
        </div>

        <div class="story-block" style="flex-direction: row-reverse;">
            <div class="story-img">
                <img src="https://images.unsplash.com/photo-1517433456452-f9633a875f6f?auto=format&fit=crop&w=800&q=80" alt="Cozy bakery counter inside Baker Best">
            </div>
            <div class="story-content">
                <span class="subtitle" style="font-family:var(--font-handwritten); font-size:1.8rem; color:var(--secondary);">Our Philosophy</span>
                <h3 style="margin-top: 5px;">Values Baked into Every Loaf</h3>
                <p>
                    We believe a bakery is more than just a place to buy food—it is the warm heart of the neighbourhood. This philosophy shapes every choice we make:
                </p>
                <ul style="margin: 20px 0; padding-left: 20px; list-style-type: disc;">
                    <li style="margin-bottom:10px;"><strong style="color:var(--primary);">Local Farms First:</strong> We source 90% of our heritage grains and fresh fruits from sustainable farms located within a 50-mile radius.</li>
                    <li style="margin-bottom:10px;"><strong style="color:var(--primary);">Zero Waste Kitchen:</strong> Any unsold bread at the end of the day is either repurposed into croutons/pudding or donated to local food shelters.</li>
                    <li style="margin-bottom:10px;"><strong style="color:var(--primary);">Community Hub:</strong> We pay fair wages, hire locally, and regularly run open baking workshops for children and adults.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Timeline Section -->
<section class="section timeline-section" style="background-color: #FAF8F5;" aria-label="Bakery Milestones">
    <div class="container">
        <div class="section-title">
            <span class="subtitle">Our Growth</span>
            <h2>Our Journey Through Time</h2>
        </div>
        
        <div class="timeline">
            <!-- Timeline Item 1 -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-card">
                    <div class="timeline-date">2012</div>
                    <h4>The First Loaf</h4>
                    <p>Thomas Miller builds a stone-and-brick wood-fired oven in his backyard, baking 20 loaves of sourdough a day for local farmers' markets.</p>
                </div>
            </div>
            
            <!-- Timeline Item 2 -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-card">
                    <div class="timeline-date">2016</div>
                    <h4>Opening the High Street Shop</h4>
                    <p>Word of mouth spreads. We open our first official retail bakery on High Street, introducing traditional French pastries to the menu.</p>
                </div>
            </div>
            
            <!-- Timeline Item 3 -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-card">
                    <div class="timeline-date">2021</div>
                    <h4>Adding the Cafe & Workshops</h4>
                    <p>We expand into the adjacent shop, creating a cozy café area and launching weekend masterclasses to teach the community sourdough baking.</p>
                </div>
            </div>
            
            <!-- Timeline Item 4 -->
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-card">
                    <div class="timeline-date">2026</div>
                    <h4>Going Fully Digital</h4>
                    <p>We launch our online ordering platform, allowing customers to easily book fresh pickups and deliveries, keeping the craft alive in the digital age.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="section team-section" aria-label="Meet the Bakers">
    <div class="container">
        <div class="section-title">
            <span class="subtitle">Artisan Minds</span>
            <h2>Meet Our Skilled Bakers</h2>
        </div>
        
        <div class="team-grid">
            <!-- Team Member 1 -->
            <article class="team-card">
                <div class="team-img">
                    <img src="https://images.unsplash.com/photo-1577219491135-ce391730fb2c?auto=format&fit=crop&w=500&q=80" alt="Thomas Miller, Founder & Head Baker">
                </div>
                <h4>Thomas Miller</h4>
                <div class="team-role">Founder & Head Baker</div>
                <p style="padding: 0 20px; font-size: 0.88rem;">With 20+ years of hands-on experience, Thomas leads the kitchen with a dedication to traditional wild fermentation methods.</p>
            </article>
            
            <!-- Team Member 2 -->
            <article class="team-card">
                <div class="team-img">
                    <img src="https://images.unsplash.com/photo-1581299894007-aaa50297cf16?auto=format&fit=crop&w=500&q=80" alt="Elena Rostova, Pastry Chef">
                </div>
                <h4>Elena Rostova</h4>
                <div class="team-role">Master Pastry Chef</div>
                <p style="padding: 0 20px; font-size: 0.88rem;">Elena studied in Paris and supervises the delicate lamination process of our buttery croissants and seasonal tarts.</p>
            </article>
            
            <!-- Team Member 3 -->
            <article class="team-card">
                <div class="team-img">
                    <img src="https://images.unsplash.com/photo-1595273670150-db0c3c3e4498?auto=format&fit=crop&w=500&q=80" alt="Marcus Thompson, Cafe Manager & Barista">
                </div>
                <h4>Marcus Thompson</h4>
                <div class="team-role">Cafe Manager & Barista</div>
                <p style="padding: 0 20px; font-size: 0.88rem;">Marcus coordinates our cafe experience, matching our delicious baked goods with the perfect specialty organic coffees.</p>
            </article>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
