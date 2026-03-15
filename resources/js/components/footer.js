/**
 * Footer Component JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    initBackToTop();
    initCookieConsent();
    initNewsletterForm();
});

/**
 * Initialize back to top button
 */
function initBackToTop() {
    const backToTop = document.getElementById('backToTop');
    
    if (backToTop) {
        // Show/hide button based on scroll position
        window.addEventListener('scroll', function() {
            if (window.scrollY > 500) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });
        
        // Scroll to top on click
        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
}

/**
 * Initialize cookie consent
 */
function initCookieConsent() {
    const cookieConsent = document.getElementById('cookieConsent');
    
    if (!cookieConsent) return;
    
    // Check if user already made a choice
    const cookieChoice = localStorage.getItem('cookieConsent');
    
    if (!cookieChoice) {
        // Show cookie consent after a short delay
        setTimeout(() => {
            cookieConsent.style.display = 'block';
        }, 1000);
    }
    
    // Accept cookies
    const acceptBtn = document.getElementById('acceptCookies');
    if (acceptBtn) {
        acceptBtn.addEventListener('click', function() {
            localStorage.setItem('cookieConsent', 'accepted');
            cookieConsent.style.display = 'none';
            
            // Enable analytics if needed
            enableAnalytics();
        });
    }
    
    // Decline cookies
    const declineBtn = document.getElementById('declineCookies');
    if (declineBtn) {
        declineBtn.addEventListener('click', function() {
            localStorage.setItem('cookieConsent', 'declined');
            cookieConsent.style.display = 'none';
        });
    }
}

/**
 * Enable analytics (example)
 */
function enableAnalytics() {
    // Load analytics scripts here if needed
    console.log('Analytics enabled');
}

/**
 * Initialize newsletter form
 */
function initNewsletterForm() {
    const newsletterForm = document.querySelector('.newsletter-form');
    
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const emailInput = this.querySelector('input[type="email"]');
            const checkbox = this.querySelector('input[type="checkbox"]');
            
            // Validate email
            if (!isValidEmail(emailInput.value)) {
                showNewsletterError('Vui lòng nhập email hợp lệ');
                return;
            }
            
            // Validate checkbox
            if (!checkbox.checked) {
                showNewsletterError('Vui lòng đồng ý với điều khoản');
                return;
            }
            
            // Submit form
            submitNewsletterForm(this);
        });
    }
}

/**
 * Validate email format
 */
function isValidEmail(email) {
    const re = /^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i;
    return re.test(email);
}

/**
 * Show newsletter error
 */
function showNewsletterError(message) {
    const form = document.querySelector('.newsletter-form');
    let errorDiv = form.querySelector('.newsletter-error');
    
    if (!errorDiv) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'alert alert-danger newsletter-error';
        form.prepend(errorDiv);
    }
    
    errorDiv.textContent = message;
    
    // Remove after 3 seconds
    setTimeout(() => {
        errorDiv.remove();
    }, 3000);
}

/**
 * Submit newsletter form via AJAX
 */
function submitNewsletterForm(form) {
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Disable button and show loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang xử lý...';
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            const successDiv = document.createElement('div');
            successDiv.className = 'alert alert-success';
            successDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
            form.prepend(successDiv);
            
            // Reset form
            form.reset();
            
            // Remove success message after 5 seconds
            setTimeout(() => {
                successDiv.remove();
            }, 5000);
        } else {
            showNewsletterError(data.message || 'Có lỗi xảy ra');
        }
    })
    .catch(error => {
        console.error('Newsletter error:', error);
        showNewsletterError('Có lỗi xảy ra. Vui lòng thử lại sau.');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
}

/**
 * Auto-hide alerts after 5 seconds
 */
setTimeout(() => {
    const alerts = document.querySelectorAll('.alert:not(.newsletter-error)');
    alerts.forEach(alert => {
        alert.style.transition = 'opacity 0.5s ease';
        alert.style.opacity = '0';
        setTimeout(() => {
            alert.remove();
        }, 500);
    });
}, 5000);