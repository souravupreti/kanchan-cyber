/**
 * Main JavaScript - Cybersecurity Portal
 * Handles navigation, form validation, and interactions
 */

// ============ NAVIGATION ============

document.addEventListener('DOMContentLoaded', () => {
    // Hamburger menu toggle
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');

    if (hamburger) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('active');
        });

        // Close menu when link is clicked
        const links = navLinks.querySelectorAll('a');
        links.forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navLinks.classList.remove('active');
            });
        });
    }

    // Set active nav link based on current page
    setActiveNavLink();

    // Initialize expandable items
    initializeExpandables();
});

/**
 * Set active nav link based on current page
 */
function setActiveNavLink() {
    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    const navLinks = document.querySelectorAll('.nav-links a');

    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (href.includes(currentPage)) {
            link.classList.add('active');
        } else if (currentPage === '' && href.includes('index')) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}

// ============ FORM VALIDATION ============

/**
 * Validate email format
 * @param string email
 * @return boolean
 */
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Show validation error on form field
 * @param element - Form element to highlight
 * @param message - Error message
 */
function showFieldError(element, message) {
    element.classList.add('error');
    let errorDiv = element.nextElementSibling;
    if (!errorDiv || !errorDiv.classList.contains('field-error')) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'field-error message error';
        errorDiv.style.marginTop = '0.5rem';
        errorDiv.style.fontSize = '0.9rem';
        element.parentNode.insertBefore(errorDiv, element.nextSibling);
    }
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
}

/**
 * Clear validation error from form field
 * @param element - Form element
 */
function clearFieldError(element) {
    element.classList.remove('error');
    const errorDiv = element.nextElementSibling;
    if (errorDiv && errorDiv.classList.contains('field-error')) {
        errorDiv.style.display = 'none';
    }
}

/**
 * Validate contact form
 * @return boolean
 */
function validateContactForm() {
    const form = document.getElementById('contactForm');
    if (!form) return false;

    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const subject = document.getElementById('subject');
    const message = document.getElementById('message');

    let isValid = true;

    // Clear previous errors
    [name, email, subject, message].forEach(field => clearFieldError(field));

    // Validate name
    if (!name.value.trim()) {
        showFieldError(name, 'Name is required');
        isValid = false;
    }

    // Validate email
    if (!email.value.trim()) {
        showFieldError(email, 'Email is required');
        isValid = false;
    } else if (!validateEmail(email.value)) {
        showFieldError(email, 'Please enter a valid email');
        isValid = false;
    }

    // Validate subject
    if (!subject.value.trim()) {
        showFieldError(subject, 'Subject is required');
        isValid = false;
    }

    // Validate message
    if (!message.value.trim()) {
        showFieldError(message, 'Message is required');
        isValid = false;
    } else if (message.value.trim().length < 10) {
        showFieldError(message, 'Message must be at least 10 characters');
        isValid = false;
    }

    return isValid;
}

/**
 * Validate incident report form
 * @return boolean
 */
function validateIncidentForm() {
    const form = document.getElementById('incidentForm');
    if (!form) return false;

    const name = document.getElementById('name');
    const email = document.getElementById('email');
    const attackType = document.getElementById('attackType');
    const description = document.getElementById('description');

    let isValid = true;

    // Clear previous errors
    [name, email, attackType, description].forEach(field => clearFieldError(field));

    // Validate name
    if (!name.value.trim()) {
        showFieldError(name, 'Name is required');
        isValid = false;
    }

    // Validate email
    if (!email.value.trim()) {
        showFieldError(email, 'Email is required');
        isValid = false;
    } else if (!validateEmail(email.value)) {
        showFieldError(email, 'Please enter a valid email');
        isValid = false;
    }

    // Validate attack type
    if (!attackType.value) {
        showFieldError(attackType, 'Please select an attack type');
        isValid = false;
    }

    // Validate description
    if (!description.value.trim()) {
        showFieldError(description, 'Description is required');
        isValid = false;
    } else if (description.value.trim().length < 20) {
        showFieldError(description, 'Description must be at least 20 characters');
        isValid = false;
    }

    return isValid;
}

// ============ EXPANDABLE ITEMS ============

/**
 * Initialize expandable items for tips page
 */
function initializeExpandables() {
    const expandables = document.querySelectorAll('.expandable');
    expandables.forEach(item => {
        item.addEventListener('click', () => {
            item.classList.toggle('active');
        });
    });
}

// ============ UTILITY FUNCTIONS ============

/**
 * Show temporary success/error message
 * @param string message
 * @param string type - 'success', 'error', or 'warning'
 * @param int duration - milliseconds to show message
 */
function showMessage(message, type = 'success', duration = 5000) {
    const container = document.createElement('div');
    container.className = `message ${type}`;
    container.textContent = message;
    container.style.position = 'fixed';
    container.style.top = '80px';
    container.style.right = '20px';
    container.style.zIndex = '9999';
    container.style.maxWidth = '300px';
    container.style.animation = 'slideInDown 0.5s ease-out';

    document.body.appendChild(container);

    setTimeout(() => {
        container.style.animation = 'slideInDown 0.5s ease-out reverse';
        setTimeout(() => container.remove(), 500);
    }, duration);
}

/**
 * Prevent default form submission and validate
 * @param event - Form submit event
 * @param validationFunction - Function to validate form
 */
function preventDefaultSubmit(event, validationFunction) {
    event.preventDefault();
    if (validationFunction && validationFunction()) {
        event.target.submit();
    }
}

/**
 * Scroll to element smoothly
 * @param elementId - ID of element to scroll to
 */
function scrollToElement(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth' });
    }
}

// ============ FORM SUBMISSION HANDLERS ============

// Prevent form submission without validation
document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            if (!validateContactForm()) {
                e.preventDefault();
            }
        });
    }

    const incidentForm = document.getElementById('incidentForm');
    if (incidentForm) {
        incidentForm.addEventListener('submit', (e) => {
            if (!validateIncidentForm()) {
                e.preventDefault();
            }
        });
    }
});
