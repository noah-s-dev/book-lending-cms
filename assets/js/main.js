/**
 * Book Lending CMS - Main JavaScript
 * Handles interactive functionality and UI enhancements
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initializeDropdowns();
    initializeMobileMenu();
    initializeFormValidation();
    initializeDateInputs();
    initializeTableInteractions();
    initializeAlerts();
});

/**
 * Initialize dropdown menus
 */
function initializeDropdowns() {
    const dropdownToggles = document.querySelectorAll('.user-dropdown-toggle');
    
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const dropdown = this.nextElementSibling;
            const arrow = this.querySelector('.dropdown-arrow');
            
            // Close other dropdowns
            document.querySelectorAll('.user-dropdown-menu').forEach(menu => {
                if (menu !== dropdown) {
                    menu.classList.remove('show');
                }
            });
            
            // Toggle current dropdown
            dropdown.classList.toggle('show');
            
            // Rotate arrow
            if (dropdown.classList.contains('show')) {
                arrow.style.transform = 'rotate(180deg)';
            } else {
                arrow.style.transform = 'rotate(0deg)';
            }
        });
    });
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function() {
        document.querySelectorAll('.user-dropdown-menu').forEach(menu => {
            menu.classList.remove('show');
        });
        document.querySelectorAll('.dropdown-arrow').forEach(arrow => {
            arrow.style.transform = 'rotate(0deg)';
        });
    });
}

/**
 * Initialize mobile menu functionality
 */
function initializeMobileMenu() {
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const mobileNav = document.querySelector('.mobile-nav');
    
    if (mobileToggle && mobileNav) {
        mobileToggle.addEventListener('click', function() {
            const isOpen = mobileNav.style.display === 'block';
            
            if (isOpen) {
                mobileNav.style.display = 'none';
                this.classList.remove('active');
            } else {
                mobileNav.style.display = 'block';
                this.classList.add('active');
            }
        });
        
        // Close mobile menu when clicking on links
        const mobileLinks = mobileNav.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileNav.style.display = 'none';
                mobileToggle.classList.remove('active');
            });
        });
        
        // Close mobile menu on window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                mobileNav.style.display = 'none';
                mobileToggle.classList.remove('active');
            }
        });
    }
}



/**
 * Initialize form validation and enhancements
 */
function initializeFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        // Add loading state to submit buttons
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'Processing...';
                submitBtn.disabled = true;
                
                // Re-enable after 5 seconds as fallback
                setTimeout(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }, 5000);
            }
        });
        
        // Real-time validation for email fields
        const emailInputs = form.querySelectorAll('input[type="email"]');
        emailInputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateEmail(this);
            });
        });
        
        // Password confirmation validation
        const passwordInput = form.querySelector('input[name="password"]');
        const confirmPasswordInput = form.querySelector('input[name="confirm_password"]');
        
        if (passwordInput && confirmPasswordInput) {
            confirmPasswordInput.addEventListener('input', function() {
                validatePasswordMatch(passwordInput, this);
            });
        }
        
        // Due date validation
        const lendDateInput = form.querySelector('input[name="lend_date"]');
        const dueDateInput = form.querySelector('input[name="due_date"]');
        
        if (lendDateInput && dueDateInput) {
            lendDateInput.addEventListener('change', function() {
                validateDateRange(this, dueDateInput);
            });
            
            dueDateInput.addEventListener('change', function() {
                validateDateRange(lendDateInput, this);
            });
        }
    });
}

/**
 * Validate email format
 */
function validateEmail(input) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const isValid = emailRegex.test(input.value) || input.value === '';
    
    if (isValid) {
        input.style.borderColor = '#d1d5db';
        removeFieldError(input);
    } else {
        input.style.borderColor = '#ef4444';
        showFieldError(input, 'Please enter a valid email address');
    }
}

/**
 * Validate password match
 */
function validatePasswordMatch(passwordInput, confirmInput) {
    const isMatch = passwordInput.value === confirmInput.value;
    
    if (isMatch || confirmInput.value === '') {
        confirmInput.style.borderColor = '#d1d5db';
        removeFieldError(confirmInput);
    } else {
        confirmInput.style.borderColor = '#ef4444';
        showFieldError(confirmInput, 'Passwords do not match');
    }
}

/**
 * Validate date range
 */
function validateDateRange(lendInput, dueInput) {
    if (lendInput.value && dueInput.value) {
        const lendDate = new Date(lendInput.value);
        const dueDate = new Date(dueInput.value);
        
        if (dueDate < lendDate) {
            dueInput.style.borderColor = '#ef4444';
            showFieldError(dueInput, 'Due date cannot be earlier than lend date');
        } else {
            dueInput.style.borderColor = '#d1d5db';
            removeFieldError(dueInput);
        }
    }
}

/**
 * Show field error message
 */
function showFieldError(input, message) {
    removeFieldError(input);
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error';
    errorDiv.style.color = '#ef4444';
    errorDiv.style.fontSize = '0.75rem';
    errorDiv.style.marginTop = '0.25rem';
    errorDiv.textContent = message;
    
    input.parentNode.appendChild(errorDiv);
}

/**
 * Remove field error message
 */
function removeFieldError(input) {
    const existingError = input.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
}

/**
 * Initialize date input enhancements
 */
function initializeDateInputs() {
    const dateInputs = document.querySelectorAll('input[type="date"]');
    
    dateInputs.forEach(input => {
        // Set max date for return date inputs to today
        if (input.name === 'return_date') {
            const today = new Date().toISOString().split('T')[0];
            input.max = today;
        }
        
        // Auto-calculate due date when lend date changes
        if (input.name === 'lend_date') {
            input.addEventListener('change', function() {
                const dueDateInput = document.querySelector('input[name="due_date"]');
                if (dueDateInput && !dueDateInput.value) {
                    const lendDate = new Date(this.value);
                    const dueDate = new Date(lendDate);
                    dueDate.setDate(dueDate.getDate() + 30); // Default 30 days
                    
                    dueDateInput.value = dueDate.toISOString().split('T')[0];
                }
            });
        }
    });
}

/**
 * Initialize table interactions
 */
function initializeTableInteractions() {
    const tables = document.querySelectorAll('.records-table');
    
    tables.forEach(table => {
        // Add hover effects and click handlers
        const rows = table.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            // Make rows clickable to view details
            row.addEventListener('click', function(e) {
                // Don't trigger if clicking on action buttons
                if (e.target.closest('.action-buttons-small')) {
                    return;
                }
                
                const editLink = this.querySelector('a[href*="edit_record"]');
                if (editLink) {
                    window.location.href = editLink.href;
                }
            });
            
            // Add cursor pointer style
            row.style.cursor = 'pointer';
        });
    });
    
    // Initialize sortable headers (basic implementation)
    const sortableHeaders = document.querySelectorAll('.records-table th[data-sort]');
    sortableHeaders.forEach(header => {
        header.style.cursor = 'pointer';
        header.addEventListener('click', function() {
            // Basic sort implementation would go here
            console.log('Sort by:', this.dataset.sort);
        });
    });
}

/**
 * Initialize alert auto-dismiss
 */
function initializeAlerts() {
    const alerts = document.querySelectorAll('.alert');
    
    alerts.forEach(alert => {
        // Auto-dismiss success alerts after 5 seconds
        if (alert.classList.contains('alert-success')) {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s ease';
                
                setTimeout(() => {
                    alert.remove();
                }, 500);
            }, 5000);
        }
        
        // Add close button to alerts
        const closeBtn = document.createElement('button');
        closeBtn.innerHTML = '×';
        closeBtn.style.cssText = `
            float: right;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0;
            margin-left: 1rem;
            opacity: 0.7;
        `;
        
        closeBtn.addEventListener('click', function() {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.3s ease';
            
            setTimeout(() => {
                alert.remove();
            }, 300);
        });
        
        alert.appendChild(closeBtn);
    });
}

/**
 * Utility function to format dates
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

/**
 * Utility function to calculate days between dates
 */
function daysBetween(date1, date2) {
    const oneDay = 24 * 60 * 60 * 1000;
    const firstDate = new Date(date1);
    const secondDate = new Date(date2);
    
    return Math.round(Math.abs((firstDate - secondDate) / oneDay));
}

/**
 * Show loading spinner
 */
function showLoading() {
    const loader = document.createElement('div');
    loader.id = 'loading-spinner';
    loader.innerHTML = `
        <div style="
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        ">
            <div style="
                background: white;
                padding: 2rem;
                border-radius: 0.5rem;
                text-align: center;
            ">
                <div style="
                    width: 2rem;
                    height: 2rem;
                    border: 3px solid #f3f4f6;
                    border-top: 3px solid #3b82f6;
                    border-radius: 50%;
                    animation: spin 1s linear infinite;
                    margin: 0 auto 1rem;
                "></div>
                <p>Loading...</p>
            </div>
        </div>
    `;
    
    // Add spin animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);
    
    document.body.appendChild(loader);
}

/**
 * Hide loading spinner
 */
function hideLoading() {
    const loader = document.getElementById('loading-spinner');
    if (loader) {
        loader.remove();
    }
}

/**
 * Show confirmation dialog
 */
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

/**
 * Copy text to clipboard
 */
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show temporary success message
        const toast = document.createElement('div');
        toast.textContent = 'Copied to clipboard!';
        toast.style.cssText = `
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: #10b981;
            color: white;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            z-index: 1000;
            animation: slideIn 0.3s ease;
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    });
}

// Add slideIn animation
const slideInStyle = document.createElement('style');
slideInStyle.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
`;
document.head.appendChild(slideInStyle);

