/**
 * Search Modal
 */

(function() {
  const searchBtn = document.getElementById('searchBtn');
  const searchModal = document.getElementById('searchModal');
  const searchModalClose = document.getElementById('searchModalClose');
  
  searchBtn.addEventListener('click', function() {
    searchModal.classList.add('active');
    document.body.style.overflow = 'hidden';
    
    // فوکوس روی اینپوت
    setTimeout(() => {
      const input = searchModal.querySelector('.search-input');
      if (input) input.focus();
    }, 300);
  });
  
  searchModalClose.addEventListener('click', function() {
    searchModal.classList.remove('active');
    document.body.style.overflow = '';
  });
  
  searchModal.addEventListener('click', function(e) {
    if (e.target === searchModal) {
      searchModal.classList.remove('active');
      document.body.style.overflow = '';
    }
  });
})();
