/* main.js - Core Interactive Script for Baker Best Bakery */

document.addEventListener('DOMContentLoaded', () => {
    // ----------------------------------------------------
    // 1. Mobile Navigation Menu Toggle
    // ----------------------------------------------------
    const mobileToggle = document.getElementById('mobileToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (mobileToggle && navMenu) {
        mobileToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            
            // Hamburger icon animation transitions
            const bars = mobileToggle.querySelectorAll('.bar');
            bars[0].style.transform = navMenu.classList.contains('active') ? 'rotate(45deg) translate(5px, 6px)' : 'none';
            bars[1].style.opacity = navMenu.classList.contains('active') ? '0' : '1';
            bars[2].style.transform = navMenu.classList.contains('active') ? 'rotate(-45deg) translate(5px, -6px)' : 'none';
        });
    }

    // ----------------------------------------------------
    // 2. Homepage Hero Image Slider
    // ----------------------------------------------------
    const slides = document.querySelectorAll('.hero-slider .slide');
    if (slides.length > 0) {
        let currentSlide = 0;
        const slideInterval = 5000; // 5 seconds interval
        
        function nextSlide() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }
        
        setInterval(nextSlide, slideInterval);
    }

    // ----------------------------------------------------
    // 3. Product & Gallery Filtering System
    // ----------------------------------------------------
    const filterButtons = document.querySelectorAll('.filter-btn');
    const menuItems = document.querySelectorAll('.menu-card, .gallery-item');
    
    if (filterButtons.length > 0 && menuItems.length > 0) {
        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Set active class on filter buttons
                filterButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                
                const filterValue = button.getAttribute('data-filter');
                
                // Show/hide matching items
                menuItems.forEach(item => {
                    const itemCategory = item.getAttribute('data-category');
                    if (filterValue === 'all' || itemCategory === filterValue) {
                        item.style.display = 'flex';
                        // Add a subtle entrance animation
                        item.style.animation = 'fadeIn 0.4s ease-out forwards';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    }

    // ----------------------------------------------------
    // 4. Menu Page Real-time Search Filter
    // ----------------------------------------------------
    const menuSearch = document.getElementById('menuSearch');
    if (menuSearch) {
        menuSearch.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase().trim();
            const activeFilter = document.querySelector('.filter-btn.active').getAttribute('data-filter');
            
            menuItems.forEach(item => {
                const name = item.querySelector('h3').textContent.toLowerCase();
                const desc = item.querySelector('p').textContent.toLowerCase();
                const category = item.getAttribute('data-category');
                
                const matchesSearch = name.includes(query) || desc.includes(query);
                const matchesCategory = activeFilter === 'all' || category === activeFilter;
                
                if (matchesSearch && matchesCategory) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }

    // ----------------------------------------------------
    // 5. Gallery Lightbox Functionality
    // ----------------------------------------------------
    const galleryItems = document.querySelectorAll('.gallery-item');
    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const lightboxCaption = document.getElementById('lightboxCaption');
    const lightboxClose = document.getElementById('lightboxClose');
    
    if (galleryItems.length > 0 && lightbox && lightboxImg) {
        galleryItems.forEach(item => {
            item.addEventListener('click', () => {
                const img = item.querySelector('img');
                const title = item.querySelector('h4').textContent;
                const desc = item.querySelector('p').textContent;
                
                lightboxImg.src = img.src;
                lightboxCaption.textContent = `${title} - ${desc}`;
                lightbox.style.display = 'flex';
            });
        });
        
        const closeLightbox = () => {
            lightbox.style.display = 'none';
            lightboxImg.src = '';
        };
        
        lightboxClose.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) {
                closeLightbox();
            }
        });
        
        // Escape key to close lightbox
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && lightbox.style.display === 'flex') {
                closeLightbox();
            }
        });
    }

    // ----------------------------------------------------
    // 6. Online Shopping Cart (Stored in localStorage)
    // ----------------------------------------------------
    let cart = JSON.parse(localStorage.getItem('baker_best_cart')) || [];
    
    // Update global cart badge
    function updateCartCount() {
        const cartCountBadge = document.getElementById('cartCount');
        if (cartCountBadge) {
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            cartCountBadge.textContent = count;
        }
    }
    
    // Save cart state
    function saveCart() {
        localStorage.setItem('baker_best_cart', JSON.stringify(cart));
        updateCartCount();
    }
    
    // Add item to cart
    window.addToCart = function(id, name, price, imageUrl) {
        price = parseFloat(price);
        const existingItem = cart.find(item => item.id === id);
        
        if (existingItem) {
            existingItem.quantity += 1;
        } else {
            cart.push({ id, name, price, imageUrl, quantity: 1 });
        }
        
        saveCart();
        
        // Visual button confirmation state change
        const btn = document.querySelector(`.add-cart-btn[data-id="${id}"]`);
        if (btn) {
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fa-solid fa-check"></i> Added';
            btn.style.backgroundColor = '#6A8D73'; // Green
            setTimeout(() => {
                btn.innerHTML = originalHTML;
                btn.style.backgroundColor = ''; // Restore to CSS variable default
            }, 1000);
        }
        
        // If on order.php page, refresh the display
        if (document.getElementById('cartItemsContainer')) {
            renderCartPage();
        }
    };
    
    // Quantity modifications
    window.updateQty = function(id, delta) {
        const item = cart.find(item => item.id === id);
        if (item) {
            item.quantity += delta;
            if (item.quantity <= 0) {
                cart = cart.filter(item => item.id !== id);
            }
            saveCart();
            renderCartPage();
        }
    };
    
    // Remove item completely
    window.removeFromCart = function(id) {
        cart = cart.filter(item => item.id !== id);
        saveCart();
        renderCartPage();
    };

    // Render cart summary table on order.php
    function renderCartPage() {
        const container = document.getElementById('cartItemsContainer');
        const totalSpan = document.getElementById('cartTotal');
        const cartSubtotalSpan = document.getElementById('cartSubtotal');
        const inputItemsData = document.getElementById('orderItemsData');
        const inputTotalPrice = document.getElementById('orderTotalPrice');
        
        if (!container) return; // Not on checkout page
        
        if (cart.length === 0) {
            container.innerHTML = '<div class="cart-empty-msg"><i class="fa-solid fa-basket-shopping" style="font-size: 2.5rem; margin-bottom:10px; color:#D48C5F;"></i><p>Your cart is empty. Head to our <a href="menu.php" style="text-decoration:underline; font-weight:600;">Menu</a> to add fresh bakes!</p></div>';
            if (totalSpan) totalSpan.textContent = '£0.00';
            if (cartSubtotalSpan) cartSubtotalSpan.textContent = '£0.00';
            
            // Disable order button if cart is empty
            const submitBtn = document.getElementById('placeOrderBtn');
            if (submitBtn) submitBtn.disabled = true;
            return;
        }
        
        // Enable order button
        const submitBtn = document.getElementById('placeOrderBtn');
        if (submitBtn) submitBtn.disabled = false;
        
        let html = '';
        let subtotal = 0;
        
        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            subtotal += itemTotal;
            
            html += `
                <div class="cart-item">
                    <img src="${item.imageUrl}" alt="${item.name}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-price">£${item.price.toFixed(2)}</div>
                    </div>
                    <div class="cart-item-qty">
                        <button class="qty-btn" onclick="updateQty('${item.id}', -1)">-</button>
                        <span>${item.quantity}</span>
                        <button class="qty-btn" onclick="updateQty('${item.id}', 1)">+</button>
                    </div>
                    <button class="cart-item-remove" onclick="removeFromCart('${item.id}')" aria-label="Remove item">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </div>
            `;
        });
        
        container.innerHTML = html;
        if (cartSubtotalSpan) cartSubtotalSpan.textContent = `£${subtotal.toFixed(2)}`;
        if (totalSpan) totalSpan.textContent = `£${subtotal.toFixed(2)}`;
        
        // Set hidden form fields
        if (inputItemsData) inputItemsData.value = JSON.stringify(cart);
        if (inputTotalPrice) inputTotalPrice.value = subtotal.toFixed(2);
    }
    
    // Initialize Cart badge on load
    updateCartCount();
    
    // Render checkout cart if on checkout page
    if (document.getElementById('cartItemsContainer')) {
        renderCartPage();
    }

    // ----------------------------------------------------
    // 7. Order Type Fields Toggle (Pickup vs Delivery)
    // ----------------------------------------------------
    const orderTypeSelect = document.getElementById('orderType');
    const addressGroup = document.getElementById('addressGroup');
    const addressInput = document.getElementById('address');
    
    if (orderTypeSelect && addressGroup) {
        const toggleAddress = () => {
            if (orderTypeSelect.value === 'delivery') {
                addressGroup.style.display = 'block';
                addressInput.setAttribute('required', 'required');
            } else {
                addressGroup.style.display = 'none';
                addressInput.removeAttribute('required');
            }
        };
        
        orderTypeSelect.addEventListener('change', toggleAddress);
        toggleAddress(); // Run once on load to ensure sync
    }

    // ----------------------------------------------------
    // 8. Order Checkout Clear Script after Successful submit
    // ----------------------------------------------------
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', () => {
            // Once form is submitted, clear the cart from localStorage
            // We use setTimeout so that page sends data first, then resets
            setTimeout(() => {
                localStorage.removeItem('baker_best_cart');
                cart = [];
                updateCartCount();
            }, 100);
        });
    }
});
