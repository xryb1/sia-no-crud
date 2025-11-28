// E-commerce Store JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Initialize components
    initializeComponents();
    
    // Setup event listeners
    setupEventListeners();
});

// Initialize components
function initializeComponents() {
    // Flash message auto-hide
    const flashMessages = document.querySelectorAll('[data-flash]');
    flashMessages.forEach(message => {
        setTimeout(() => {
            message.style.opacity = '0';
            setTimeout(() => {
                message.remove();
            }, 300);
        }, 5000);
    });
    
    // Form validation
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', handleFormValidation);
    });
}

// Setup event listeners
function setupEventListeners() {
    // Quantity inputs
    const quantityInputs = document.querySelectorAll('input[type="number"][name^="quantity"]');
    quantityInputs.forEach(input => {
        input.addEventListener('change', validateQuantity);
    });
    
    // Add to cart buttons
    const addToCartButtons = document.querySelectorAll('[data-action="add-to-cart"]');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', handleAddToCart);
    });
    
    // Product image gallery
    const productImages = document.querySelectorAll('.product-image');
    productImages.forEach(image => {
        image.addEventListener('click', handleImageGallery);
    });
    
    // Search functionality
    const searchInputs = document.querySelectorAll('input[name="search"]');
    searchInputs.forEach(input => {
        let searchTimeout;
        input.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                // Auto-submit search form after delay
                const form = this.closest('form');
                if (form) {
                    form.submit();
                }
            }, 500);
        });
    });
}

// Form validation
function handleFormValidation(event) {
    const form = event.target;
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    // Clear previous errors
    const errorElements = form.querySelectorAll('.error-message');
    errorElements.forEach(error => error.remove());
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            showFieldError(field, 'This field is required');
            isValid = false;
        }
    });
    
    // Email validation
    const emailFields = form.querySelectorAll('input[type="email"]');
    emailFields.forEach(field => {
        if (field.value && !isValidEmail(field.value)) {
            showFieldError(field, 'Please enter a valid email address');
            isValid = false;
        }
    });
    
    // Price validation
    const priceFields = form.querySelectorAll('input[type="number"][name*="price"]');
    priceFields.forEach(field => {
        if (field.value && (parseFloat(field.value) <= 0 || isNaN(parseFloat(field.value)))) {
            showFieldError(field, 'Please enter a valid price greater than 0');
            isValid = false;
        }
    });
    
    if (!isValid) {
        event.preventDefault();
    }
}

// Show field error
function showFieldError(field, message) {
    const errorElement = document.createElement('div');
    errorElement.className = 'error-message text-red-500 text-sm mt-1';
    errorElement.textContent = message;
    
    field.parentNode.appendChild(errorElement);
    field.classList.add('border-red-500');
    
    field.addEventListener('input', () => {
        field.classList.remove('border-red-500');
        errorElement.remove();
    }, { once: true });
}

// Quantity validation
function validateQuantity(event) {
    const input = event.target;
    const min = parseInt(input.min) || 0;
    const max = parseInt(input.max) || Infinity;
    const value = parseInt(input.value) || 0;
    
    if (value < min) {
        input.value = min;
        showToast('Minimum quantity is ' + min, 'warning');
    } else if (value > max) {
        input.value = max;
        showToast('Maximum quantity is ' + max, 'warning');
    }
}

// Handle add to cart
function handleAddToCart(event) {
    event.preventDefault();
    
    const button = event.currentTarget;
    const form = button.closest('form');
    const formData = new FormData(form);
    
    // Show loading state
    const originalText = button.textContent;
    button.textContent = 'Adding...';
    button.disabled = true;
    
    // Simulate API call (replace with actual fetch)
    setTimeout(() => {
        // Show success message
        showToast('Product added to cart!', 'success');
        
        // Update cart count if element exists
        const cartCount = document.querySelector('[data-cart-count]');
        if (cartCount) {
            const currentCount = parseInt(cartCount.textContent) || 0;
            cartCount.textContent = currentCount + 1;
        }
        
        // Reset button
        button.textContent = originalText;
        button.disabled = false;
    }, 500);
}

// Product image gallery
function handleImageGallery(event) {
    const clickedImage = event.currentTarget;
    const mainImage = document.querySelector('.main-product-image');
    
    if (mainImage && mainImage !== clickedImage) {
        const mainSrc = mainImage.src;
        const clickedSrc = clickedImage.src;
        
        mainImage.src = clickedSrc;
        clickedImage.src = mainSrc;
    }
}

// Email validation
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Toast notifications
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300 ${
        type === 'success' ? 'bg-green-500 text-white' :
        type === 'error' ? 'bg-red-500 text-white' :
        type === 'warning' ? 'bg-yellow-500 text-black' :
        'bg-blue-500 text-white'
    }`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        toast.style.opacity = '0';
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 300);
    }, 3000);
}

// Loading overlay
function showLoading() {
    const overlay = document.createElement('div');
    overlay.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
    overlay.innerHTML = `
        <div class="bg-white p-6 rounded-lg shadow-lg">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
            <p class="mt-2 text-gray-600">Loading...</p>
        </div>
    `;
    
    document.body.appendChild(overlay);
    return overlay;
}

function hideLoading(overlay) {
    if (overlay && overlay.parentNode) {
        overlay.parentNode.removeChild(overlay);
    }
}

// Format currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

// Debounce function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Auto-save functionality for forms
function enableAutoSave(formId, delay = 2000) {
    const form = document.getElementById(formId);
    if (!form) return;
    
    let timeout;
    
    form.addEventListener('input', () => {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            // Save to localStorage
            const formData = new FormData(form);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }
            localStorage.setItem(formId + '_draft', JSON.stringify(data));
            showToast('Draft saved automatically', 'info');
        }, delay);
    });
    
    // Load draft on page load
    const draft = localStorage.getItem(formId + '_draft');
    if (draft) {
        const data = JSON.parse(draft);
        Object.keys(data).forEach(key => {
            const input = form.querySelector(`[name="${key}"]`);
            if (input) {
                input.value = data[key];
            }
        });
    }
}

// Export functions for use in other scripts
window.EcommerceStore = {
    showToast,
    showLoading,
    hideLoading,
    formatCurrency,
    debounce,
    enableAutoSave
};