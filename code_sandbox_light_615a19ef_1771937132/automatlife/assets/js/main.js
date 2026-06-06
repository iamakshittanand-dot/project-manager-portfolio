/**
 * AutomatLife — Main JavaScript
 *
 * PERFORMANCE RULES:
 * - No jQuery, no animation libraries
 * - Pure vanilla JS only
 * - Script is deferred (non-blocking)
 * - All DOM queries cached
 * - IntersectionObserver for scroll effects
 * - Passive event listeners where applicable
 *
 * @package AutomatLife
 * @version 1.0.0
 */

'use strict';

/* =====================================================
   1. STICKY HEADER (scroll class toggle)
   ===================================================== */
(function initStickyHeader() {
  const header = document.getElementById('site-header');
  if (!header) return;

  let ticking = false;

  function updateHeader() {
    if (window.scrollY > 20) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
    ticking = false;
  }

  window.addEventListener('scroll', function () {
    if (!ticking) {
      requestAnimationFrame(updateHeader);
      ticking = true;
    }
  }, { passive: true });

  // Set initial state
  updateHeader();
})();


/* =====================================================
   2. MOBILE NAVIGATION TOGGLE
   ===================================================== */
(function initMobileNav() {
  const toggle   = document.getElementById('nav-toggle');
  const mobileNav = document.getElementById('mobile-nav');
  const body     = document.body;

  if (!toggle || !mobileNav) return;

  function openNav() {
    toggle.classList.add('active');
    toggle.setAttribute('aria-expanded', 'true');
    mobileNav.classList.add('open');
    mobileNav.setAttribute('aria-hidden', 'false');
    body.style.overflow = 'hidden'; // Prevent background scroll
  }

  function closeNav() {
    toggle.classList.remove('active');
    toggle.setAttribute('aria-expanded', 'false');
    mobileNav.classList.remove('open');
    mobileNav.setAttribute('aria-hidden', 'true');
    body.style.overflow = '';
  }

  toggle.addEventListener('click', function () {
    const isOpen = mobileNav.classList.contains('open');
    if (isOpen) {
      closeNav();
    } else {
      openNav();
    }
  });

  // Close on mobile nav link click
  mobileNav.querySelectorAll('a').forEach(function (link) {
    link.addEventListener('click', closeNav);
  });

  // Close on Escape key
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && mobileNav.classList.contains('open')) {
      closeNav();
      toggle.focus();
    }
  });

  // Close on outside click
  document.addEventListener('click', function (e) {
    if (
      mobileNav.classList.contains('open') &&
      !mobileNav.contains(e.target) &&
      !toggle.contains(e.target)
    ) {
      closeNav();
    }
  });
})();


/* =====================================================
   3. DESKTOP DROPDOWN NAVIGATION
   ===================================================== */
(function initDropdowns() {
  const dropdowns = document.querySelectorAll('.nav-dropdown');
  if (!dropdowns.length) return;

  dropdowns.forEach(function (dropdown) {
    const trigger = dropdown.querySelector('.nav-dropdown__trigger');
    const menu    = dropdown.querySelector('.nav-dropdown__menu');

    if (!trigger || !menu) return;

    // Toggle on click (keyboard accessible)
    trigger.addEventListener('click', function (e) {
      e.stopPropagation();
      const isOpen = dropdown.classList.contains('open');
      // Close all others first
      dropdowns.forEach(function (d) { d.classList.remove('open'); });
      if (!isOpen) {
        dropdown.classList.add('open');
        trigger.setAttribute('aria-expanded', 'true');
      } else {
        trigger.setAttribute('aria-expanded', 'false');
      }
    });

    // Handle arrow keys in dropdown
    trigger.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        dropdown.classList.add('open');
        trigger.setAttribute('aria-expanded', 'true');
        const firstLink = menu.querySelector('a');
        if (firstLink) firstLink.focus();
      }
    });

    // Escape closes dropdown
    menu.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        dropdown.classList.remove('open');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.focus();
      }
    });
  });

  // Close dropdowns on outside click
  document.addEventListener('click', function () {
    dropdowns.forEach(function (d) {
      d.classList.remove('open');
      const t = d.querySelector('.nav-dropdown__trigger');
      if (t) t.setAttribute('aria-expanded', 'false');
    });
  });
})();


/* =====================================================
   4. SCROLL REVEAL (IntersectionObserver)
   ===================================================== */
(function initScrollReveal() {
  const elements = document.querySelectorAll('.reveal');
  if (!elements.length) return;

  // If user prefers reduced motion, reveal everything immediately
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    elements.forEach(function (el) { el.classList.add('revealed'); });
    return;
  }

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
        observer.unobserve(entry.target); // Observe once
      }
    });
  }, {
    rootMargin: '0px 0px -60px 0px',
    threshold: 0.1
  });

  elements.forEach(function (el) { observer.observe(el); });
})();


/* =====================================================
   5. SMOOTH SCROLL (for anchor links)
   ===================================================== */
(function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const targetId = this.getAttribute('href').slice(1);
      if (!targetId) return;

      const target = document.getElementById(targetId);
      if (!target) return;

      e.preventDefault();

      const navHeight = parseInt(
        getComputedStyle(document.documentElement).getPropertyValue('--nav-height') || '72',
        10
      );

      const targetTop = target.getBoundingClientRect().top + window.scrollY - navHeight - 16;

      window.scrollTo({
        top: targetTop,
        behavior: 'smooth'
      });

      // Update focus for accessibility
      target.setAttribute('tabindex', '-1');
      target.focus({ preventScroll: true });
    });
  });
})();


/* =====================================================
   6. CONTACT FORM (AJAX Submit)
   ===================================================== */
(function initContactForm() {
  const form    = document.getElementById('contact-form');
  if (!form) return;

  const submit  = document.getElementById('contact-submit');
  const success = document.getElementById('form-success');
  const error   = document.getElementById('form-error');
  const label   = submit ? submit.querySelector('.btn-label') : null;

  // Honeypot check (extra layer on client side)
  const honeypot = form.querySelector('[name="website_url"]');

  form.addEventListener('submit', async function (e) {
    e.preventDefault();

    // Honeypot check
    if (honeypot && honeypot.value) return;

    // Basic validation
    const nameField    = form.querySelector('[name="name"]');
    const emailField   = form.querySelector('[name="email"]');
    const messageField = form.querySelector('[name="message"]');

    if (!nameField.value.trim() || !emailField.value.trim() || !messageField.value.trim()) {
      showError(
        (typeof AutomatLife !== 'undefined' && AutomatLife.strings.error) ||
        'Please fill in all required fields.'
      );
      return;
    }

    // Email format check
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(emailField.value.trim())) {
      showError('Please enter a valid email address.');
      return;
    }

    // Build form data
    const formData = new FormData(form);
    formData.append('action', 'automatlife_contact');

    // Get nonce from WordPress
    const nonceField = form.querySelector('[name="contact_nonce"]');
    if (nonceField) {
      formData.append('nonce', nonceField.value);
    } else if (typeof AutomatLife !== 'undefined') {
      formData.append('nonce', AutomatLife.nonce);
    }

    // UI: loading state
    setLoading(true);

    try {
      const ajaxUrl = (typeof AutomatLife !== 'undefined' && AutomatLife.ajaxUrl)
        ? AutomatLife.ajaxUrl
        : '/wp-admin/admin-ajax.php';

      const response = await fetch(ajaxUrl, {
        method: 'POST',
        body: formData
      });

      const data = await response.json();

      if (data.success) {
        showSuccess(data.data.message || 'Your message has been sent!');
        form.reset();
      } else {
        showError(data.data.message || 'Something went wrong. Please try again.');
      }
    } catch (err) {
      showError('Network error. Please try again.');
      console.error('Contact form error:', err);
    } finally {
      setLoading(false);
    }
  });

  function setLoading(loading) {
    if (!submit) return;
    submit.disabled = loading;
    if (label) {
      label.textContent = loading
        ? ((typeof AutomatLife !== 'undefined' && AutomatLife.strings.sending) || 'Sending…')
        : 'Send Message';
    }
  }

  function showSuccess(message) {
    if (success) {
      success.textContent = '✓ ' + message;
      success.style.display = 'block';
    }
    if (error) error.style.display = 'none';
  }

  function showError(message) {
    if (error) {
      error.textContent = '⚠ ' + message;
      error.style.display = 'block';
    }
    if (success) success.style.display = 'none';
  }
})();


/* =====================================================
   7. VIDEO PLACEHOLDER CLICK (Demo Videos)
   ===================================================== */
(function initVideoPlaceholders() {
  document.querySelectorAll('.play-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const container = btn.closest('.hero__video-container, .testimonial-video-wrap');
      if (!container) return;

      /*
        TO IMPLEMENT:
        Replace this click handler with actual video embed.
        Example: create an <iframe> for YouTube or trigger <video> play.

        const videoId = container.dataset.videoId;
        if (videoId) {
          const iframe = document.createElement('iframe');
          iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
          iframe.allow = 'autoplay; encrypted-media';
          iframe.allowFullscreen = true;
          iframe.className = 'hero__video';
          container.innerHTML = '';
          container.appendChild(iframe);
        }
      */

      // Fallback: just show a message
      const placeholder = container.querySelector('.hero__video-placeholder, .testimonial-video-wrap');
      if (placeholder) {
        const msg = document.createElement('p');
        msg.textContent = 'Replace this placeholder with your actual video embed.';
        msg.style.cssText = 'color:var(--color-primary);font-size:0.875rem;text-align:center;padding:1rem;';
        container.innerHTML = '';
        container.appendChild(msg);
      }
    });

    // Keyboard accessible
    btn.setAttribute('tabindex', '0');
    btn.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        btn.click();
      }
    });
  });
})();


/* =====================================================
   8. ACTIVE NAV LINK HIGHLIGHTING
   ===================================================== */
(function initActiveNavLinks() {
  const currentPath = window.location.pathname;
  document.querySelectorAll('.primary-nav a, .mobile-nav a').forEach(function (link) {
    const href = link.getAttribute('href');
    if (href && currentPath.includes(href) && href !== '/') {
      link.classList.add('active');
    } else if (href === '/' && currentPath === '/') {
      link.classList.add('active');
    }
  });
})();


/* =====================================================
   9. BUTTON MICRO-INTERACTIONS (ripple effect)
   ===================================================== */
(function initButtonRipple() {
  document.querySelectorAll('.btn--primary').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      // Remove existing ripple
      const existingRipple = btn.querySelector('.ripple');
      if (existingRipple) existingRipple.remove();

      const rect   = btn.getBoundingClientRect();
      const x      = e.clientX - rect.left;
      const y      = e.clientY - rect.top;
      const size   = Math.max(rect.width, rect.height) * 2;

      const ripple = document.createElement('span');
      ripple.className = 'ripple';
      ripple.style.cssText =
        'position:absolute;border-radius:50%;pointer-events:none;' +
        'background:rgba(255,255,255,0.2);' +
        'width:' + size + 'px;height:' + size + 'px;' +
        'top:' + (y - size / 2) + 'px;left:' + (x - size / 2) + 'px;' +
        'transform:scale(0);animation:ripple-anim 0.5s linear;';

      btn.style.position = 'relative';
      btn.style.overflow = 'hidden';
      btn.appendChild(ripple);

      ripple.addEventListener('animationend', function () {
        ripple.remove();
      });
    });
  });

  // Inject ripple keyframes if not in CSS
  if (!document.getElementById('ripple-style')) {
    const style = document.createElement('style');
    style.id = 'ripple-style';
    style.textContent =
      '@keyframes ripple-anim{to{transform:scale(1);opacity:0}}';
    document.head.appendChild(style);
  }
})();


/* =====================================================
   10. FORM INPUT FOCUS EFFECTS (micro-interaction)
   ===================================================== */
(function initFormEffects() {
  document.querySelectorAll('.form-input, .form-textarea, .form-select').forEach(function (input) {
    const group = input.closest('.form-group');
    if (!group) return;

    const label = group.querySelector('.form-label');

    input.addEventListener('focus', function () {
      if (label) label.style.color = 'var(--color-primary)';
    });

    input.addEventListener('blur', function () {
      if (label) label.style.color = '';
    });
  });
})();


/* =====================================================
   11. LAZY LOAD IMAGES (native + polyfill)
   ===================================================== */
(function initLazyImages() {
  // Modern browsers support native loading="lazy"
  // This is a lightweight fallback for older browsers
  if ('loading' in HTMLImageElement.prototype) return; // Native support

  const images = document.querySelectorAll('img[loading="lazy"]');
  if (!images.length) return;

  const imgObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        const img = entry.target;
        if (img.dataset.src) {
          img.src = img.dataset.src;
        }
        imgObserver.unobserve(img);
      }
    });
  }, { rootMargin: '200px' });

  images.forEach(function (img) { imgObserver.observe(img); });
})();


/* =====================================================
   12. PERFORMANCE: Remove no-js fallbacks
   ===================================================== */
document.documentElement.classList.remove('no-js');
document.documentElement.classList.add('js');
