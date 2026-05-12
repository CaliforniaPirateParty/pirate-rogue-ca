/**
 * California Pirate Party - Front-end JS
 */
(function() {
  'use strict';

  // Mobile nav toggle
  var toggle = document.getElementById('mobile-nav-toggle');
  var navLinks = document.getElementById('nav-links');
  if (toggle && navLinks) {
    toggle.addEventListener('click', function() {
      navLinks.classList.toggle('active');
      this.setAttribute('aria-expanded', navLinks.classList.contains('active'));
    });
  }

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
    anchor.addEventListener('click', function(e) {
      var target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        // Close mobile nav if open
        if (navLinks && navLinks.classList.contains('active')) {
          navLinks.classList.remove('active');
        }
      }
    });
  });

  // Terminal typing effect (only on front page)
  var terminalBody = document.querySelector('.terminal-body');
  if (terminalBody) {
    // The terminal content is already in the HTML (SEO-friendly).
    // Add a subtle fade-in effect on scroll.
    var observer = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting) {
          entry.target.style.opacity = '1';
          entry.target.style.transform = 'translateY(0)';
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.2 });

    var terminal = document.querySelector('.terminal');
    if (terminal) {
      terminal.style.opacity = '0';
      terminal.style.transform = 'translateY(20px)';
      terminal.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
      observer.observe(terminal);
    }
  }

  // Announcement bar — rotate messages (future: can add more)
  var announcements = [
    '&#9888; Your ISP sold your browsing history 12 times this year. We\'re the only party trying to stop it.',
    '&#9888; California spent $0 on digital rights legislation this year. We want to change that.',
    '&#9888; 23 CA cities use facial recognition. Zero require your consent.'
  ];
  var announcementEl = document.querySelector('.announcement');
  if (announcementEl && announcements.length > 1) {
    var currentIndex = 0;
    setInterval(function() {
      currentIndex = (currentIndex + 1) % announcements.length;
      // Keep the link at the end
      announcementEl.innerHTML = announcements[currentIndex] +
        ' <a href="#manifesto">Read our platform &rarr;</a>';
    }, 8000);
  }
})();
