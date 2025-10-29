/**
 * Hero Slider
 */

(function() {
  let currentSlide = 0;
  const slides = document.querySelectorAll('.hero-slide');
  const dots = document.querySelectorAll('.hero-nav-dot');
  const totalSlides = slides.length;
  
  if (totalSlides === 0) return;
  
  function showSlide(index) {
    slides.forEach(slide => slide.classList.remove('active'));
    dots.forEach(dot => dot.classList.remove('active'));
    
    if (index >= totalSlides) currentSlide = 0;
    if (index < 0) currentSlide = totalSlides - 1;
    
    slides[currentSlide].classList.add('active');
    dots[currentSlide].classList.add('active');
  }
  
  function nextSlide() {
    currentSlide++;
    showSlide(currentSlide);
  }
  
  function prevSlide() {
    currentSlide--;
    showSlide(currentSlide);
  }
  
  // Auto slide
  let slideInterval = setInterval(nextSlide, 5000);
  
  // دکمه‌های بعدی/قبلی
  const nextBtn = document.getElementById('heroNext');
  const prevBtn = document.getElementById('heroPrev');
  
  if (nextBtn) {
    nextBtn.addEventListener('click', function() {
      clearInterval(slideInterval);
      nextSlide();
      slideInterval = setInterval(nextSlide, 5000);
    });
  }
  
  if (prevBtn) {
    prevBtn.addEventListener('click', function() {
      clearInterval(slideInterval);
      prevSlide();
      slideInterval = setInterval(nextSlide, 5000);
    });
  }
  
  // Dots navigation
  dots.forEach((dot, index) => {
    dot.addEventListener('click', function() {
      clearInterval(slideInterval);
      currentSlide = index;
      showSlide(currentSlide);
      slideInterval = setInterval(nextSlide, 5000);
    });
  });
})();
