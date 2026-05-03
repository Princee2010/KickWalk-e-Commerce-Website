/**
 * Mobile Navigation JavaScript
 * Handles responsive navigation, mobile menu, and touch interactions
 */

class MobileNavigation {
  constructor() {
    this.dropdownToggle = document.querySelector('.dropdown-toggle');
    this.dropdown = document.querySelector('.dropdown');
    this.navbar = document.querySelector('.navbar');
    this.isMenuOpen = false;
    this.backdrop = null;
    
    this.init();
  }

  init() {
    if (!this.dropdownToggle || !this.dropdown) return;
    
    this.setupEventListeners();
    this.createBackdrop();
    this.handleResize();
    this.addTouchSupport();
  }

  setupEventListeners() {
    // Toggle menu on button click
    this.dropdownToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      this.toggleMenu();
    });

    // Close menu when clicking outside
    document.addEventListener('click', (e) => {
      if (!this.dropdown.contains(e.target) && !this.dropdownToggle.contains(e.target)) {
        this.closeMenu();
      }
    });

    // Handle escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && this.isMenuOpen) {
        this.closeMenu();
        this.dropdownToggle.focus();
      }
    });

    // Handle window resize
    window.addEventListener('resize', () => {
      this.handleResize();
    });

    // Close menu when clicking on menu items
    this.dropdown.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        this.closeMenu();
      });
    });
  }

  createBackdrop() {
    this.backdrop = document.createElement('div');
    this.backdrop.className = 'dropdown-backdrop';
    this.backdrop.addEventListener('click', () => {
      this.closeMenu();
    });
    document.body.appendChild(this.backdrop);
  }

  toggleMenu() {
    if (this.isMenuOpen) {
      this.closeMenu();
    } else {
      this.openMenu();
    }
  }

  openMenu() {
    this.isMenuOpen = true;
    this.dropdown.classList.add('show');
    this.backdrop.classList.add('show');
    this.dropdownToggle.setAttribute('aria-expanded', 'true');
    
    // Prevent body scroll on mobile
    document.body.style.overflow = 'hidden';
    
    // Focus first menu item for accessibility
    const firstMenuItem = this.dropdown.querySelector('a');
    if (firstMenuItem) {
      setTimeout(() => firstMenuItem.focus(), 100);
    }

    // Add haptic feedback
    this.vibrate(50);
  }

  closeMenu() {
    this.isMenuOpen = false;
    this.dropdown.classList.remove('show');
    this.backdrop.classList.remove('show');
    this.dropdownToggle.setAttribute('aria-expanded', 'false');
    
    // Restore body scroll
    document.body.style.overflow = '';
  }

  handleResize() {
    // Close menu if window is resized to desktop size
    if (window.innerWidth > 768 && this.isMenuOpen) {
      this.closeMenu();
    }
  }

  addTouchSupport() {
    // Add touch-friendly interactions
    this.dropdown.querySelectorAll('a').forEach(link => {
      let touchStartTime = 0;
      
      link.addEventListener('touchstart', (e) => {
        touchStartTime = Date.now();
        link.style.transform = 'scale(0.98)';
      });
      
      link.addEventListener('touchend', (e) => {
        const touchDuration = Date.now() - touchStartTime;
        
        // Reset transform
        setTimeout(() => {
          link.style.transform = '';
        }, 150);
        
        // Add haptic feedback for quick taps
        if (touchDuration < 200) {
          this.vibrate(30);
        }
      });
      
      link.addEventListener('touchcancel', () => {
        link.style.transform = '';
      });
    });
  }

  vibrate(duration) {
    if ('vibrate' in navigator) {
      navigator.vibrate(duration);
    }
  }
}

// Search functionality enhancement
class SearchEnhancement {
  constructor() {
    this.searchForm = document.querySelector('.search-form');
    this.searchInput = document.querySelector('.search-form input');
    this.init();
  }

  init() {
    if (!this.searchForm || !this.searchInput) return;
    
    this.setupSearchFeatures();
  }

  setupSearchFeatures() {
    // Add search suggestions (placeholder for future enhancement)
    this.searchInput.addEventListener('input', (e) => {
      const query = e.target.value.trim();
      if (query.length > 2) {
        // Future: Add search suggestions
        this.showSearchSuggestions(query);
      } else {
        this.hideSearchSuggestions();
      }
    });

    // Handle search form submission
    this.searchForm.addEventListener('submit', (e) => {
      const query = this.searchInput.value.trim();
      if (!query) {
        e.preventDefault();
        this.searchInput.focus();
        this.showSearchError('Please enter a search term');
      }
    });

    // Clear search on escape
    this.searchInput.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        this.searchInput.value = '';
        this.searchInput.blur();
        this.hideSearchSuggestions();
      }
    });
  }

  showSearchSuggestions(query) {
    // Placeholder for search suggestions
    console.log('Search suggestions for:', query);
  }

  hideSearchSuggestions() {
    // Placeholder for hiding search suggestions
  }

  showSearchError(message) {
    // Create temporary error message
    const errorDiv = document.createElement('div');
    errorDiv.textContent = message;
    errorDiv.style.cssText = `
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      background: #dc3545;
      color: white;
      padding: 8px 12px;
      border-radius: 0 0 8px 8px;
      font-size: 0.9rem;
      z-index: 1000;
    `;
    
    this.searchForm.style.position = 'relative';
    this.searchForm.appendChild(errorDiv);
    
    setTimeout(() => {
      errorDiv.remove();
    }, 3000);
  }
}

// Smooth scroll enhancement
class SmoothScrolling {
  constructor() {
    this.init();
  }

  init() {
    // Add smooth scrolling to anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', (e) => {
        const targetId = anchor.getAttribute('href');
        const targetElement = document.querySelector(targetId);
        
        if (targetElement) {
          e.preventDefault();
          targetElement.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
  }
}

// Performance optimization
class PerformanceOptimizer {
  constructor() {
    this.init();
  }

  init() {
    this.lazyLoadImages();
    this.optimizeAnimations();
  }

  lazyLoadImages() {
    // Add intersection observer for lazy loading
    if ('IntersectionObserver' in window) {
      const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            const img = entry.target;
            if (img.dataset.src) {
              img.src = img.dataset.src;
              img.removeAttribute('data-src');
              observer.unobserve(img);
            }
          }
        });
      });

      document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
      });
    }
  }

  optimizeAnimations() {
    // Reduce animations for users who prefer reduced motion
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      document.documentElement.style.setProperty('--animation-duration', '0.01ms');
    }
  }
}

// Accessibility enhancements
class AccessibilityEnhancer {
  constructor() {
    this.init();
  }

  init() {
    this.enhanceKeyboardNavigation();
    this.addSkipLinks();
    this.improveScreenReaderSupport();
  }

  enhanceKeyboardNavigation() {
    // Add visible focus indicators
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Tab') {
        document.body.classList.add('keyboard-navigation');
      }
    });

    document.addEventListener('mousedown', () => {
      document.body.classList.remove('keyboard-navigation');
    });
  }

  addSkipLinks() {
    // Add skip to main content link
    const skipLink = document.createElement('a');
    skipLink.href = '#main-content';
    skipLink.textContent = 'Skip to main content';
    skipLink.className = 'skip-link';
    skipLink.style.cssText = `
      position: absolute;
      top: -40px;
      left: 6px;
      background: #000;
      color: white;
      padding: 8px;
      text-decoration: none;
      border-radius: 4px;
      z-index: 1000;
      transition: top 0.3s;
    `;

    skipLink.addEventListener('focus', () => {
      skipLink.style.top = '6px';
    });

    skipLink.addEventListener('blur', () => {
      skipLink.style.top = '-40px';
    });

    document.body.insertBefore(skipLink, document.body.firstChild);
  }

  improveScreenReaderSupport() {
    // Add ARIA labels where missing
    document.querySelectorAll('button:not([aria-label]):not([aria-labelledby])').forEach(button => {
      if (!button.textContent.trim()) {
        const icon = button.querySelector('i');
        if (icon) {
          const iconClass = icon.className;
          let label = 'Button';
          
          if (iconClass.includes('fa-bars')) label = 'Open menu';
          else if (iconClass.includes('fa-search')) label = 'Search';
          else if (iconClass.includes('fa-user')) label = 'User account';
          else if (iconClass.includes('fa-shopping-cart')) label = 'Shopping cart';
          
          button.setAttribute('aria-label', label);
        }
      }
    });
  }
}

// Initialize all components when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
  new MobileNavigation();
  new SearchEnhancement();
  new SmoothScrolling();
  new PerformanceOptimizer();
  new AccessibilityEnhancer();
});

// Export for potential use in other scripts
if (typeof module !== 'undefined' && module.exports) {
  module.exports = {
    MobileNavigation,
    SearchEnhancement,
    SmoothScrolling,
    PerformanceOptimizer,
    AccessibilityEnhancer
  };
}
