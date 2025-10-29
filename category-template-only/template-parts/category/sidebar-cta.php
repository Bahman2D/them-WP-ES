<?php
/**
 * Template Part: Sidebar CTA
 * 
 * باکس تماس و درخواست قیمت در سایدبار
 * 
 * @package Eghbal_Steel
 */

$page_title = get_the_title();
?>

<div class="sidebar-cta-widget">
    <div class="cta-widget-header">
        <div class="cta-icon">📞</div>
        <h3 class="cta-title">نیاز به مشاوره؟</h3>
        <p class="cta-subtitle">کارشناسان ما آماده کمک هستند</p>
    </div>
    
    <div class="cta-widget-content">
        <div class="cta-feature">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span>مشاوره تخصصی رایگان</span>
        </div>
        
        <div class="cta-feature">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span>قیمت به‌روز و رقابتی</span>
        </div>
        
        <div class="cta-feature">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span>تحویل سریع در سراسر ایران</span>
        </div>
        
        <div class="cta-feature">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span>تضمین اصالت کالا</span>
        </div>
    </div>
    
    <div class="cta-widget-actions">
        <a href="tel:02188888888" class="btn btn-primary btn-block">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
            </svg>
            <span>تماس تلفنی</span>
        </a>
        
        <button class="btn btn-outline btn-block" onclick="document.getElementById('contact-form')?.scrollIntoView({behavior: 'smooth'})">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                <polyline points="22,6 12,13 2,6"></polyline>
            </svg>
            <span>درخواست قیمت</span>
        </button>
    </div>
    
    <div class="cta-widget-footer">
        <div class="working-hours">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
            <span>شنبه تا پنج‌شنبه: 8 صبح - 5 عصر</span>
        </div>
    </div>
</div>

<style>
.sidebar-cta-widget {
    background: linear-gradient(135deg, var(--category-accent) 0%, var(--category-accent-dark) 100%);
    border-radius: var(--radius-xl);
    padding: 2rem;
    color: white;
    box-shadow: var(--shadow-lg);
}

.cta-widget-header {
    text-align: center;
    margin-bottom: 1.5rem;
}

.cta-icon {
    font-size: 3rem;
    margin-bottom: 0.5rem;
}

.cta-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0.5rem 0;
}

.cta-subtitle {
    opacity: 0.9;
    margin: 0;
}

.cta-widget-content {
    margin-bottom: 1.5rem;
}

.cta-feature {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.cta-feature:last-child {
    border-bottom: none;
}

.cta-feature svg {
    flex-shrink: 0;
}

.cta-widget-actions {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
}

.btn-block {
    width: 100%;
    justify-content: center;
}

.btn-outline {
    background: white;
    color: var(--category-accent);
    border: 2px solid white;
}

.btn-outline:hover {
    background: rgba(255,255,255,0.1);
    color: white;
}

.cta-widget-footer {
    text-align: center;
    padding-top: 1rem;
    border-top: 1px solid rgba(255,255,255,0.2);
}

.working-hours {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    opacity: 0.9;
}
</style>
