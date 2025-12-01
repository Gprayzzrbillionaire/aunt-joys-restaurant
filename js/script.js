// Cart functionality - Updated version
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
    initializeMealRotation();
});

function initializeApp() {
    setupEventListeners();
    setupCartModal();
    syncCartWithSession();
}

function setupEventListeners() {
    // Mobile menu
    const mobileMenu = document.querySelector('.mobile-menu');
    const nav = document.querySelector('nav ul');
    const header = document.getElementById('header');
    
    if (mobileMenu && nav) {
        mobileMenu.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            nav.classList.toggle('show');
            
            // Toggle hamburger animation
            const icon = mobileMenu.querySelector('i');
            if (nav.classList.contains('show')) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
        
        // Close menu when clicking on nav links
        nav.addEventListener('click', function(e) {
            if (e.target.tagName === 'A') {
                nav.classList.remove('show');
                const icon = mobileMenu.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    }

    // Header scroll effect with throttling
    if (header) {
        let ticking = false;
        
        function updateHeader() {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            ticking = false;
        }
        
        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(updateHeader);
                ticking = true;
            }
        });
    }

    // Close mobile menu when clicking outside or on escape
    document.addEventListener('click', function(e) {
        if (nav && nav.classList.contains('show') && 
            !e.target.closest('nav') && 
            !e.target.closest('.mobile-menu')) {
            nav.classList.remove('show');
            const icon = mobileMenu?.querySelector('i');
            if (icon) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        }
    });
    
    // Close mobile menu on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && nav && nav.classList.contains('show')) {
            nav.classList.remove('show');
            const icon = mobileMenu?.querySelector('i');
            if (icon) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        }
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768 && nav && nav.classList.contains('show')) {
            nav.classList.remove('show');
            const icon = mobileMenu?.querySelector('i');
            if (icon) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        }
    });
}

function setupCartModal() {
    const cartIcon = document.getElementById('cartIcon');
    const cartModal = document.getElementById('cartModal');
    const closeCart = document.getElementById('closeCart');

    // Only setup if cart modal exists on this page
    if (cartModal) {
        // Cart icon click
        if (cartIcon) {
            cartIcon.addEventListener('click', function(e) {
                e.preventDefault();
                updateCartModal();
                cartModal.style.display = 'flex';
            });
        }

        // Close cart
        if (closeCart) {
            closeCart.addEventListener('click', function(e) {
                e.preventDefault();
                cartModal.style.display = 'none';
            });
        }

        // Close modal when clicking outside
        cartModal.addEventListener('click', function(e) {
            if (e.target === cartModal) {
                cartModal.style.display = 'none';
            }
        });
    }
}

// Update cart modal content from session
function updateCartModal() {
    const cartItems = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');
    const cartCount = document.querySelector('.cart-count');
    
    if (!cartItems) return;
    
    // Fetch current cart data from server
    const basePath = window.location.pathname.includes('/customer/') || window.location.pathname.includes('/admin/') || window.location.pathname.includes('/manager/') || window.location.pathname.includes('/staff/') ? '../includes/get_cart.php' : 'includes/get_cart.php';
    fetch(basePath)
        .then(response => response.json())
        .then(cart => {
            let total = 0;
            cartItems.innerHTML = '';
            
            if (cart.length === 0) {
                cartItems.innerHTML = '<p style="text-align: center; padding: 20px; color: #666;">Your cart is empty</p>';
            } else {
                cart.forEach(item => {
                    const itemTotal = item.price * item.quantity;
                    total += itemTotal;
                    
                    const cartItem = document.createElement('div');
                    cartItem.className = 'cart-item';
                    cartItem.innerHTML = `
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-price">MK ${item.price.toLocaleString()}</div>
                        </div>
                        <div class="cart-item-quantity">
                            <span>Qty: ${item.quantity}</span>
                            <a href="../customer/remove_from_cart.php?id=${item.id}&redirect=modal" class="remove-item"
                               onclick="return confirm('Remove this item from cart?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    `;
                    cartItems.appendChild(cartItem);
                });
            }
            
            if (cartTotal) cartTotal.textContent = `MK ${total.toLocaleString()}`;
            if (cartCount) cartCount.textContent = cart.reduce((sum, item) => sum + item.quantity, 0);
        })
        .catch(error => {
            console.error('Error fetching cart:', error);
            cartItems.innerHTML = '<p style="text-align: center; padding: 20px; color: #666;">Error loading cart</p>';
        });
}

// Sync cart count with session on page load
function syncCartWithSession() {
    const cartCount = document.querySelector('.cart-count');
    if (!cartCount) return;
    
    const basePath = window.location.pathname.includes('/customer/') || window.location.pathname.includes('/admin/') || window.location.pathname.includes('/manager/') || window.location.pathname.includes('/staff/') ? '../includes/get_cart.php' : 'includes/get_cart.php';
    fetch(basePath)
        .then(response => response.json())
        .then(cart => {
            const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
            cartCount.textContent = totalItems;
        })
        .catch(error => {
            console.error('Error syncing cart:', error);
        });
}

// Show notification
function showNotification(message, type = 'info') {
    // Remove existing notifications first
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notif => notif.remove());
    
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <span>${message}</span>
        <button class="notification-close">&times;</button>
    `;
    
    // Add styles if not already added
    if (!document.querySelector('#notification-styles')) {
        const styles = document.createElement('style');
        styles.id = 'notification-styles';
        styles.textContent = `
            .notification {
                position: fixed;
                top: 100px;
                right: 20px;
                background: var(--primary);
                color: white;
                padding: 15px 20px;
                border-radius: 5px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                z-index: 10000;
                display: flex;
                align-items: center;
                gap: 15px;
                animation: slideIn 0.3s ease;
                max-width: 400px;
            }
            
            .notification-success { background: var(--secondary); }
            .notification-error { background: #e74c3c; }
            .notification-info { background: #3498db; }
            
            .notification-close {
                background: none;
                border: none;
                color: white;
                font-size: 18px;
                cursor: pointer;
                padding: 0;
                width: 20px;
                height: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }
            
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(styles);
    }
    
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
    
    // Close button
    notification.querySelector('.notification-close').addEventListener('click', () => {
        notification.remove();
    });
}

// Check if URL has success parameter and show notification
window.addEventListener('load', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('added_to_cart')) {
        showNotification('Item added to cart!', 'success');
        syncCartWithSession();
    }
    
    if (urlParams.has('cart_updated')) {
        showNotification('Cart updated successfully!', 'success');
        syncCartWithSession();
    }
    
    if (urlParams.has('cart_cleared')) {
        showNotification('Cart cleared successfully!', 'info');
        syncCartWithSession();
    }
    
    if (urlParams.has('item_removed')) {
        showNotification('Item removed from cart!', 'info');
        syncCartWithSession();
    }
});

// Make functions available globally for debugging
window.debugCart = function() {
    const basePath = window.location.pathname.includes('/customer/') || window.location.pathname.includes('/admin/') || window.location.pathname.includes('/manager/') || window.location.pathname.includes('/staff/') ? '../includes/get_cart.php' : 'includes/get_cart.php';
    fetch(basePath)
        .then(response => response.json())
        .then(cart => {
            console.log('Cart contents:', cart);
            alert('Cart items: ' + cart.length + '\nCheck console for details.');
        })
        .catch(error => {
            console.error('Error debugging cart:', error);
            alert('Error loading cart data');
        });
};

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.remove();
                }
            }, 500);
        }, 5000);
    });
});

// Dynamic meal rotation functionality
function initializeMealRotation() {
    const menuItems = document.getElementById('menuItems');
    if (!menuItems) return;
    
    // Start rotation after 5 seconds, then every 8 seconds
    setTimeout(() => {
        shuffleMeals();
        setInterval(shuffleMeals, 8000);
    }, 5000);
}

function shuffleMeals() {
    const menuContainer = document.getElementById('menuItems');
    if (!menuContainer) return;
    
    const menuItems = Array.from(menuContainer.children);
    if (menuItems.length < 2) return;
    
    // Add fade out animation
    menuItems.forEach((item, index) => {
        item.style.animation = 'fadeOut 0.5s ease-in-out';
    });
    
    setTimeout(() => {
        // Shuffle array
        for (let i = menuItems.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [menuItems[i], menuItems[j]] = [menuItems[j], menuItems[i]];
        }
        
        // Clear container and re-append shuffled items
        menuContainer.innerHTML = '';
        menuItems.forEach((item, index) => {
            item.style.animation = `fadeIn 0.5s ease-in-out ${index * 0.1}s both`;
            menuContainer.appendChild(item);
        });
    }, 500);
}

// Smooth scrolling for anchor links
document.addEventListener('DOMContentLoaded', function() {
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                const headerHeight = document.getElementById('header').offsetHeight;
                const targetPosition = targetElement.offsetTop - headerHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
                
                // Close mobile menu if open
                const nav = document.querySelector('nav ul');
                if (nav && nav.classList.contains('show')) {
                    nav.classList.remove('show');
                }
            }
        });
    });
});