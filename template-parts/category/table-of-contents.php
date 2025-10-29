<?php
/**
 * Template Part: Table of Contents
 * 
 * فهرست مطالب کناری (Sticky Sidebar)
 * - لینک‌های سریع به بخش‌های صفحه
 * - نمایش بخش فعال
 * 
 * @package Eghbal_Steel
 */

$page_title = get_the_title();
?>

<div class="toc-widget sticky-widget">
    <div class="toc-header">
        <h3 class="toc-title">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="8" y1="6" x2="21" y2="6"></line>
                <line x1="8" y1="12" x2="21" y2="12"></line>
                <line x1="8" y1="18" x2="21" y2="18"></line>
                <line x1="3" y1="6" x2="3.01" y2="6"></line>
                <line x1="3" y1="12" x2="3.01" y2="12"></line>
                <line x1="3" y1="18" x2="3.01" y2="18"></line>
            </svg>
            <span>فهرست مطالب</span>
        </h3>
    </div>
    
    <nav class="toc-nav" aria-label="فهرست مطالب">
        <ul class="toc-list">
            <li class="toc-item">
                <a href="#alloys-section" class="toc-link" data-section="alloys-section">
                    <span class="toc-icon">🔧</span>
                    <span class="toc-text">آلیاژهای موجود</span>
                </a>
            </li>
            
            <li class="toc-item">
                <a href="#comparison-section" class="toc-link" data-section="comparison-section">
                    <span class="toc-icon">⚖️</span>
                    <span class="toc-text">مقایسه آلیاژها</span>
                </a>
            </li>
            
            <li class="toc-item">
                <a href="#features-section" class="toc-link" data-section="features-section">
                    <span class="toc-icon">✨</span>
                    <span class="toc-text">ویژگی‌های برجسته</span>
                </a>
            </li>
            
            <li class="toc-item">
                <a href="#applications-section" class="toc-link" data-section="applications-section">
                    <span class="toc-icon">🎯</span>
                    <span class="toc-text">کاربردها و صنایع</span>
                </a>
            </li>
            
            <li class="toc-item">
                <a href="#buying-tips-section" class="toc-link" data-section="buying-tips-section">
                    <span class="toc-icon">✅</span>
                    <span class="toc-text">نکات خرید</span>
                </a>
            </li>
            
            <li class="toc-item">
                <a href="#faq-section" class="toc-link" data-section="faq-section">
                    <span class="toc-icon">❓</span>
                    <span class="toc-text">سوالات متداول</span>
                </a>
            </li>
        </ul>
    </nav>
</div>

<script>
// Smooth scroll و نمایش بخش فعال
document.addEventListener('DOMContentLoaded', function() {
    const tocLinks = document.querySelectorAll('.toc-link');
    const sections = document.querySelectorAll('[id$="-section"]');
    
    // Smooth scroll
    tocLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                const headerOffset = 100;
                const elementPosition = targetSection.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Intersection Observer برای نمایش بخش فعال
    const observerOptions = {
        root: null,
        rootMargin: '-100px 0px -50% 0px',
        threshold: 0
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const id = entry.target.getAttribute('id');
                
                // حذف کلاس active از همه
                tocLinks.forEach(link => link.classList.remove('active'));
                
                // اضافه کردن کلاس active به لینک مربوطه
                const activeLink = document.querySelector(`.toc-link[data-section="${id}"]`);
                if (activeLink) {
                    activeLink.classList.add('active');
                }
            }
        });
    }, observerOptions);
    
    sections.forEach(section => observer.observe(section));
});
</script>

<style>
.toc-widget {
    background: var(--bg-primary);
    border: 1px solid var(--border-light);
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.sticky-widget {
    position: sticky;
    top: 100px;
}

.toc-header {
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--border-light);
}

.toc-title {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
}

.toc-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.toc-item {
    margin-bottom: 0.25rem;
}

.toc-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem;
    border-radius: var(--radius-md);
    color: var(--text-secondary);
    text-decoration: none;
    transition: all 0.2s ease;
    position: relative;
}

.toc-link:hover {
    background: var(--bg-secondary);
    color: var(--category-accent);
    padding-right: 1rem;
}

.toc-link.active {
    background: var(--category-accent-light);
    color: var(--category-accent);
    font-weight: 600;
    border-right: 3px solid var(--category-accent);
}

.toc-icon {
    font-size: 1.1rem;
    flex-shrink: 0;
}

.toc-text {
    font-size: 0.95rem;
}
</style>
