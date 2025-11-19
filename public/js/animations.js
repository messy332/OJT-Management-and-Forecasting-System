// NGIPA Animation Scripts

document.addEventListener('DOMContentLoaded', function() {
    
    // Add smooth animations to navigation links
    const navLinks = document.querySelectorAll('nav a');
    navLinks.forEach((link, index) => {
        link.classList.add('sidebar-item', 'transition-smooth');
        link.style.animationDelay = `${index * 0.05}s`;
    });

    // Add hover effects to cards
    const cards = document.querySelectorAll('.bg-white.rounded, .bg-white.shadow, [class*="card"]');
    cards.forEach(card => {
        card.classList.add('hover-lift', 'transition-smooth');
    });

    // Add animations to buttons
    const buttons = document.querySelectorAll('button, .btn, [type="submit"]');
    buttons.forEach(button => {
        if (!button.classList.contains('no-animate')) {
            button.classList.add('btn-animate', 'transition-smooth');
        }
    });

    // Add animations to table rows
    const tableRows = document.querySelectorAll('tbody tr');
    tableRows.forEach((row, index) => {
        row.classList.add('table-row', 'animate-fade-in-up', 'stagger-item');
        row.style.opacity = '0';
        setTimeout(() => {
            row.style.opacity = '1';
        }, index * 50);
    });

    // Add animations to form inputs on focus
    const inputs = document.querySelectorAll('input, textarea, select');
    inputs.forEach(input => {
        input.classList.add('transition-smooth');
        input.addEventListener('focus', function() {
            this.style.transform = 'scale(1.02)';
            this.style.boxShadow = '0 0 0 3px rgba(34, 197, 94, 0.1)';
        });
        input.addEventListener('blur', function() {
            this.style.transform = 'scale(1)';
            this.style.boxShadow = '';
        });
    });

    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in-up');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe elements with data-animate attribute
    const animateElements = document.querySelectorAll('[data-animate]');
    animateElements.forEach(el => observer.observe(el));

    // Add ripple effect to buttons
    function createRipple(event) {
        const button = event.currentTarget;
        const ripple = document.createElement('span');
        const diameter = Math.max(button.clientWidth, button.clientHeight);
        const radius = diameter / 2;

        ripple.style.width = ripple.style.height = `${diameter}px`;
        ripple.style.left = `${event.clientX - button.offsetLeft - radius}px`;
        ripple.style.top = `${event.clientY - button.offsetTop - radius}px`;
        ripple.classList.add('ripple');

        const rippleStyle = document.createElement('style');
        rippleStyle.textContent = `
            .ripple {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.6);
                transform: scale(0);
                animation: ripple-animation 0.6s ease-out;
                pointer-events: none;
            }
            @keyframes ripple-animation {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        if (!document.querySelector('style[data-ripple]')) {
            rippleStyle.setAttribute('data-ripple', 'true');
            document.head.appendChild(rippleStyle);
        }

        const existingRipple = button.querySelector('.ripple');
        if (existingRipple) {
            existingRipple.remove();
        }

        button.style.position = 'relative';
        button.style.overflow = 'hidden';
        button.appendChild(ripple);

        setTimeout(() => ripple.remove(), 600);
    }

    // Add ripple to all buttons
    buttons.forEach(button => {
        button.addEventListener('click', createRipple);
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '#!') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });

    // Add loading animation for forms
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.classList.add('animate-pulse');
                submitBtn.style.opacity = '0.7';
            }
        });
    });

    // Add stagger animation to lists
    const lists = document.querySelectorAll('ul, ol');
    lists.forEach(list => {
        const items = list.querySelectorAll('li');
        items.forEach((item, index) => {
            if (!item.querySelector('a')) return;
            item.style.opacity = '0';
            item.classList.add('animate-fade-in-left');
            setTimeout(() => {
                item.style.opacity = '1';
            }, index * 30);
        });
    });

    // Add hover effect to stat cards
    const statCards = document.querySelectorAll('[class*="stat"], [class*="metric"]');
    statCards.forEach(card => {
        card.classList.add('hover-scale', 'transition-bounce');
    });

    // Animate numbers (count up effect)
    function animateValue(element, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const value = Math.floor(progress * (end - start) + start);
            element.textContent = value.toLocaleString();
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }

    // Find and animate number elements
    const numberElements = document.querySelectorAll('[data-count]');
    numberElements.forEach(el => {
        const endValue = parseInt(el.getAttribute('data-count'));
        if (!isNaN(endValue)) {
            animateValue(el, 0, endValue, 2000);
        }
    });

    // Add page transition effect
    window.addEventListener('beforeunload', function() {
        document.body.style.opacity = '0';
        document.body.style.transition = 'opacity 0.3s ease';
    });

    // Fade in page on load
    document.body.style.opacity = '0';
    setTimeout(() => {
        document.body.style.transition = 'opacity 0.5s ease';
        document.body.style.opacity = '1';
    }, 100);

    // Add animation to alerts/notifications
    const alerts = document.querySelectorAll('.alert, [role="alert"], .notification');
    alerts.forEach(alert => {
        alert.classList.add('notification', 'animate-fade-in-down');
    });

    // Add loading spinner for AJAX requests
    const originalFetch = window.fetch;
    window.fetch = function(...args) {
        document.body.style.cursor = 'wait';
        return originalFetch.apply(this, args).finally(() => {
            document.body.style.cursor = 'default';
        });
    };

    console.log('🎨 NGIPA Animations loaded successfully!');
});

// Export for use in other scripts
window.NGIPAAnimations = {
    fadeIn: (element) => {
        element.classList.add('animate-fade-in');
    },
    fadeOut: (element) => {
        element.style.opacity = '0';
        element.style.transition = 'opacity 0.3s ease';
    },
    slideIn: (element, direction = 'left') => {
        element.classList.add(`animate-fade-in-${direction}`);
    },
    pulse: (element) => {
        element.classList.add('animate-pulse');
        setTimeout(() => element.classList.remove('animate-pulse'), 2000);
    }
};
