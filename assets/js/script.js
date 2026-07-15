// =============================================
// TEAM MATRIX #11098 - OPTIMIZED JAVASCRIPT
// Version: 2.0 (Performance & Accessibility)
// =============================================

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // =============================================
    // CONFIGURATION
    // =============================================

    const config = {
        particleCount: window.innerWidth < 768 ? 20 : 30, // Réduit sur mobile
        animationSpeed: {
            slow: 3000,
            medium: 2000,
            fast: 1000
        },
        breakpoints: {
            mobile: 768,
            tablet: 992,
            desktop: 1200
        }
    };

    // Détection de l'appareil
    const isMobile = window.innerWidth < config.breakpoints.mobile;
    const isTablet = window.innerWidth >= config.breakpoints.mobile && window.innerWidth < config.breakpoints.tablet;

    // =============================================
    // INITIALIZATION AOS
    // =============================================

    AOS.init({
        duration: 800,
        easing: 'ease-out-cubic',
        once: true,
        offset: 100,
        delay: 50,
        disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches
    });

    // =============================================
    // NAVIGATION
    // =============================================

    const navbar = document.querySelector('.navbar-custom');
    const hamburgerBtn = document.querySelector('.btn-hamburger');
    const mobileMenu = document.querySelector('.mobile-menu');

    // Navbar scroll effect (throttled pour performance)
    let lastScrollTop = 0;
    const handleScroll = throttle(function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

        if (scrollTop > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }

        lastScrollTop = scrollTop;
    }, 100);

    window.addEventListener('scroll', handleScroll, { passive: true });

    // Mobile menu toggle
    if (hamburgerBtn && mobileMenu) {
        hamburgerBtn.addEventListener('click', function() {
            const isExpanded = mobileMenu.classList.toggle('active');

            // Accessibilité ARIA
            hamburgerBtn.setAttribute('aria-expanded', isExpanded);
            mobileMenu.setAttribute('aria-hidden', !isExpanded);

            // Changer l'icône
            const icon = hamburgerBtn.querySelector('i');
            if (isExpanded) {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            } else {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Fermer le menu au clic sur un lien
        const mobileLinks = mobileMenu.querySelectorAll('.mobile-link');
        mobileLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.remove('active');
                hamburgerBtn.setAttribute('aria-expanded', 'false');
                mobileMenu.setAttribute('aria-hidden', 'true');

                const icon = hamburgerBtn.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            });
        });
    }

    // Mettre à jour la page active automatiquement
    const currentPage = window.location.pathname.split('/').pop() || 'index.html';
    document.querySelectorAll('.nav-link-custom, .mobile-link').forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage) {
            link.classList.add('active');
        }
    });

    // =============================================
    // PARTICLES SYSTEM (Optimisé)
    // =============================================

    function createParticles() {
        if (isMobile) return; // Désactiver sur mobile

        const container = document.getElementById('heroParticles');
        if (!container) return;

        const colors = ['#8b3dff', '#00ff88', '#4d7cff', '#ff4d9e'];
        const fragment = document.createDocumentFragment();

        for (let i = 0; i < config.particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';

            const size = Math.random() * 3 + 2;
            const duration = Math.random() * 10 + 10;
            const delay = Math.random() * 5;

            Object.assign(particle.style, {
                width: `${size}px`,
                height: `${size}px`,
                left: `${Math.random() * 100}%`,
                background: colors[Math.floor(Math.random() * colors.length)],
                animationDuration: `${duration}s`,
                animationDelay: `${delay}s`,
                opacity: Math.random() * 0.5 + 0.3
            });

            fragment.appendChild(particle);
        }

        container.appendChild(fragment);
    }

    createParticles();

    // =============================================
    // PARALLAX EFFECT (Optimisé avec throttle)
    // =============================================

    if (!isMobile) {
        const handleParallax = throttle(function() {
            const scrolled = window.pageYOffset;
            const parallaxElements = document.querySelectorAll('.hero-bg');

            parallaxElements.forEach(element => {
                if (scrolled < window.innerHeight) {
                    element.style.transform = `translateY(${scrolled * 0.5}px)`;
                }
            });
        }, 16); // ~60fps

        window.addEventListener('scroll', handleParallax, { passive: true });
    }

    // =============================================
    // COUNTER ANIMATION
    // =============================================

    function animateCounter(element, target, duration = 2000) {
        const start = 0;
        const increment = target / (duration / 16);
        let current = start;

        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.textContent = target;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current);
            }
        }, 16);
    }

    // Intersection Observer pour les compteurs
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = parseInt(entry.target.getAttribute('data-target'));
                if (!isNaN(target)) {
                    animateCounter(entry.target, target);
                    counterObserver.unobserve(entry.target);
                }
            }
        });
    }, {
        threshold: 0.5,
        rootMargin: '0px'
    });

    document.querySelectorAll('.stat-number[data-target]').forEach(counter => {
        counterObserver.observe(counter);
    });

    // =============================================
    // SMOOTH SCROLL
    // =============================================

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href !== '') {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    const offsetTop = target.offsetTop - 80;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // =============================================
    // FORMULAIRE NEWSLETTER (avec validation)
    // =============================================

    const newsletterForm = document.getElementById('newsletterForm');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const emailInput = this.querySelector('input[type="email"]');
            const email = emailInput.value.trim();
            const submitBtn = this.querySelector('button[type="submit"]');

            // Validation email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showNotification('Veuillez entrer une adresse email valide', 'error');
                emailInput.focus();
                return;
            }

            // Désactiver le bouton pendant l'envoi
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Envoi...';

            try {
                // Simuler l'envoi (remplacer par votre API)
                await new Promise(resolve => setTimeout(resolve, 1500));

                // Exemple d'envoi réel avec fetch:
                /*
                const response = await fetch('https://votre-api.com/newsletter', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ email: email })
                });

                if (!response.ok) throw new Error('Erreur réseau');
                */

                showNotification('Merci! Vous êtes inscrit à notre newsletter 🎉', 'success');
                emailInput.value = '';

            } catch (error) {
                console.error('Erreur:', error);
                showNotification('Une erreur est survenue. Réessayez plus tard.', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>S\'inscrire';
            }
        });
    }

    // =============================================
    // SYSTÈME DE NOTIFICATIONS
    // =============================================

    function showNotification(message, type = 'info') {
        // Créer l'élément notification
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i>
            <span>${message}</span>
        `;

        // Ajouter les styles inline
        Object.assign(notification.style, {
            position: 'fixed',
            top: '100px',
            right: '20px',
            padding: '1rem 1.5rem',
            background: type === 'success' ? '#00ff88' : '#ff4d4d',
            color: type === 'success' ? '#000' : '#fff',
            borderRadius: '10px',
            boxShadow: '0 5px 20px rgba(0,0,0,0.3)',
            zIndex: '10000',
            animation: 'slideInRight 0.3s ease',
            fontWeight: '600'
        });

        document.body.appendChild(notification);

        // Supprimer après 4 secondes
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 4000);
    }

    // Ajouter les animations
    const notifStyle = document.createElement('style');
    notifStyle.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(notifStyle);

    // =============================================
    // CURSOR TRAIL (Desktop seulement)
    // =============================================

    if (!isMobile && !isTablet) {
        let cursorTrail = [];
        const maxTrailLength = 15;

        const handleMouseMove = throttle(function(e) {
            const trail = document.createElement('div');
            trail.className = 'cursor-trail';
            Object.assign(trail.style, {
                left: `${e.clientX}px`,
                top: `${e.clientY}px`,
                position: 'fixed',
                width: '8px',
                height: '8px',
                background: 'radial-gradient(circle, rgba(139, 61, 255, 0.6), transparent)',
                borderRadius: '50%',
                pointerEvents: 'none',
                transform: 'translate(-50%, -50%)',
                transition: 'all 0.5s ease',
                zIndex: '9999'
            });

            document.body.appendChild(trail);
            cursorTrail.push(trail);

            if (cursorTrail.length > maxTrailLength) {
                const oldTrail = cursorTrail.shift();
                oldTrail.remove();
            }

            setTimeout(() => {
                trail.style.opacity = '0';
                trail.style.transform = 'translate(-50%, -50%) scale(0)';
                setTimeout(() => trail.remove(), 500);
            }, 100);
        }, 50);

        document.addEventListener('mousemove', handleMouseMove);
    }

    // =============================================
    // BACK TO TOP BUTTON
    // =============================================

    const backToTop = document.getElementById('backToTop');
    if (backToTop) {
        const toggleBackToTop = throttle(function() {
            if (window.pageYOffset > 300) {
                backToTop.style.display = 'block';
                backToTop.style.opacity = '1';
            } else {
                backToTop.style.opacity = '0';
                setTimeout(() => {
                    if (window.pageYOffset <= 300) {
                        backToTop.style.display = 'none';
                    }
                }, 300);
            }
        }, 100);

        window.addEventListener('scroll', toggleBackToTop, { passive: true });

        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

    // =============================================
    // LAZY LOADING IMAGES (pour futures images)
    // =============================================

    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.classList.add('loaded');
                        imageObserver.unobserve(img);
                    }
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // =============================================
    // PERFORMANCE MONITORING
    // =============================================

    if ('performance' in window) {
        window.addEventListener('load', function() {
            setTimeout(() => {
                const perfData = window.performance.timing;
                const pageLoadTime = perfData.loadEventEnd - perfData.navigationStart;
                const domReady = perfData.domContentLoadedEventEnd - perfData.navigationStart;

                console.log(`%c⚡ Performance Metrics`, 'color: #00ff88; font-size: 14px; font-weight: bold;');
                console.log(`Page Load Time: ${pageLoadTime}ms`);
                console.log(`DOM Ready: ${domReady}ms`);

                // Avertissement si le chargement est lent
                if (pageLoadTime > 3000) {
                    console.warn('⚠️ Page load time is slow. Consider optimizing.');
                }
            }, 0);
        });
    }

    // =============================================
    // CONSOLE BRANDING
    // =============================================

    console.log('%c🤖 TEAM MATRIX #11098', 
        'color: #8b3dff; font-size: 24px; font-weight: bold; text-shadow: 0 0 10px #8b3dff; font-family: Orbitron, sans-serif;');
    console.log('%c🇲🇦 Première équipe FRC du Maroc et du monde arabe!', 
        'color: #00ff88; font-size: 16px; font-weight: bold;');
    console.log('%c💻 Vous êtes développeur? Rejoignez notre équipe technique!', 
        'color: #ffffff; font-size: 14px;');
    console.log('%c📧 Contact: contact@teammatrix11098.ma', 
        'color: #999; font-size: 12px;');
    console.log('%c🌐 Site web optimisé - Version 2.0', 
        'color: #8b3dff; font-size: 11px;');

    // =============================================
    // ERROR HANDLING
    // =============================================

    window.addEventListener('error', function(e) {
        console.error('Global error:', e.error);
        // Optionnel: Envoyer les erreurs à un service de monitoring
    });

    // =============================================
    // SERVICE WORKER (pour PWA future)
    // =============================================

    if ('serviceWorker' in navigator) {
        // Décommenter quand vous aurez un service worker
        /*
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .then(reg => console.log('Service Worker registered'))
                .catch(err => console.log('Service Worker registration failed'));
        });
        */
    }

});

// =============================================
// UTILITY FUNCTIONS
// =============================================

/**
 * Throttle function pour limiter le taux d'exécution
 * @param {Function} func - Fonction à throttle
 * @param {number} limit - Délai en ms
 */
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

/**
 * Debounce function pour retarder l'exécution
 * @param {Function} func - Fonction à debounce
 * @param {number} wait - Délai d'attente en ms
 */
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

/**
 * Vérifier si un élément est visible dans le viewport
 * @param {HTMLElement} element - Élément à vérifier
 */
function isElementInViewport(element) {
    const rect = element.getBoundingClientRect();
    return (
        rect.top >= 0 &&
        rect.left >= 0 &&
        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
        rect.right <= (window.innerWidth || document.documentElement.clientWidth)
    );
}

/**
 * Obtenir un paramètre URL
 * @param {string} param - Nom du paramètre
 */
function getUrlParameter(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

/**
 * Copier du texte dans le presse-papier
 * @param {string} text - Texte à copier
 */
async function copyToClipboard(text) {
    try {
        await navigator.clipboard.writeText(text);
        return true;
    } catch (err) {
        console.error('Failed to copy:', err);
        return false;
    }
}

// =============================================
// EXPORT POUR MODULES (si nécessaire)
// =============================================

if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        throttle,
        debounce,
        isElementInViewport,
        getUrlParameter,
        copyToClipboard
    };
}