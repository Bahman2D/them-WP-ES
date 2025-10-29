/**
 * Mobile Menu
 */

(function() {
  const mobileFooterMenu = document.getElementById('mobileFooterMenu');
  const mobileMenu = document.getElementById('mobileMenu');
  const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
  const mobileMenuClose = document.getElementById('mobileMenuClose');

  function openMenu() {
    mobileMenu.classList.add('active');
    mobileMenuOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeMenu() {
    mobileMenu.classList.remove('active');
    mobileMenuOverlay.classList.remove('active');
    document.body.style.overflow = '';

    // بستن همه زیرمنوهای باز
    document.querySelectorAll('.mobile-menu-item.active, .mobile-submenu-item.active, .mobile-submenu-level-2-item.active').forEach(item => {
      item.classList.remove('active');
    });
  }
  
  mobileFooterMenu.addEventListener('click', function(e) {
    e.preventDefault();
    openMenu();
  });
  
  mobileMenuClose.addEventListener('click', closeMenu);
  mobileMenuOverlay.addEventListener('click', closeMenu);
  
  // آکاردئون منوی موبایل
  document.querySelectorAll('.mobile-menu-item > .mobile-menu-link').forEach(item => {
    item.addEventListener('click', function(e) {
      const parent = this.parentElement;
      const hasSubmenu = parent.querySelector('.mobile-submenu');
      
      if (hasSubmenu) {
        e.preventDefault();
        parent.classList.toggle('active');
      }
    });
  });
  
  // آکاردئون سطح دوم منوی موبایل
  document.querySelectorAll('.mobile-submenu-item > .mobile-submenu-link').forEach(item => {
    item.addEventListener('click', function(e) {
      const parent = this.parentElement;
      const hasSubmenu = parent.querySelector('.mobile-submenu-level-2');

      if (hasSubmenu) {
        e.preventDefault();
        parent.classList.toggle('active');
      }
    });
  });

  // آکاردئون سطح سوم منوی موبایل
  document.querySelectorAll('.mobile-submenu-level-2-item > .mobile-submenu-level-2-link').forEach(item => {
    item.addEventListener('click', function(e) {
      const parent = this.parentElement;
      const hasSubmenu = parent.querySelector('.mobile-submenu-level-3');

      if (hasSubmenu) {
        e.preventDefault();
        parent.classList.toggle('active');
      }
    });
  });
})();
