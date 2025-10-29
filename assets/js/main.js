/**
 * Main JavaScript
 * اسکریپت اصلی قالب
 */

(function() {
  'use strict';
  
  // هدر Scroll
  window.addEventListener('scroll', function() {
    const header = document.getElementById('header');
    if (window.scrollY > 50) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  });
  
  // فوتر موبایل - کلاس active
  const mobileFooterItems = document.querySelectorAll('.mobile-footer-item:not(#mobileFooterMenu)');
  mobileFooterItems.forEach(item => {
    item.addEventListener('click', function() {
      mobileFooterItems.forEach(i => i.classList.remove('active'));
      this.classList.add('active');
    });
  });
  
})();
