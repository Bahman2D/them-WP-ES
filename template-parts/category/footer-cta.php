<?php
/**
 * Template Part: Footer CTA
 * 
 * بخش CTA انتهای صفحه - تشویق به تماس و خرید
 * 
 * @package Eghbal_Steel
 */

$page_title = get_the_title();
?>

<section class="category-footer-cta">
    <div class="footer-cta-bg">
        <div class="footer-cta-pattern"></div>
    </div>
    
    <div class="container">
        <div class="footer-cta-content">
            
            <div class="footer-cta-main">
                <div class="footer-cta-icon" data-aos="zoom-in">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                </div>
                
                <h2 class="footer-cta-title" data-aos="fade-up" data-aos-delay="100">
                    آماده خرید <?php echo esc_html($page_title); ?> هستید؟
                </h2>
                
                <p class="footer-cta-description" data-aos="fade-up" data-aos-delay="200">
                    تیم کارشناسان ما آماده ارائه مشاوره تخصصی رایگان و ارائه بهترین قیمت به شما هستند
                </p>
                
                <div class="footer-cta-actions" data-aos="fade-up" data-aos-delay="300">
                    <a href="tel:02188888888" class="btn btn-primary btn-lg cta-btn-phone">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                        <span class="btn-text">
                            <span class="btn-label">تماس فوری</span>
                            <span class="btn-phone">021-8888-8888</span>
                        </span>
                    </a>
                    
                    <button class="btn btn-outline btn-lg cta-btn-form" onclick="document.getElementById('contact-form')?.scrollIntoView({behavior: 'smooth'})">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                            <polyline points="22,6 12,13 2,6"></polyline>
                        </svg>
                        <span>درخواست قیمت آنلاین</span>
                    </button>
                </div>
            </div>
            
            <!-- آمار و ویژگی‌ها -->
            <div class="footer-cta-features" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-box">
                    <div class="feature-box-icon">✓</div>
                    <div class="feature-box-content">
                        <div class="feature-box-title">تضمین اصالت</div>
                        <div class="feature-box-text">گواهی تست معتبر</div>
                    </div>
                </div>
                
                <div class="feature-box">
                    <div class="feature-box-icon">🚚</div>
                    <div class="feature-box-content">
                        <div class="feature-box-title">ارسال سریع</div>
                        <div class="feature-box-text">در سراسر کشور</div>
                    </div>
                </div>
                
                <div class="feature-box">
                    <div class="feature-box-icon">💰</div>
                    <div class="feature-box-content">
                        <div class="feature-box-title">قیمت رقابتی</div>
                        <div class="feature-box-text">به‌روز و مناسب</div>
                    </div>
                </div>
                
                <div class="feature-box">
                    <div class="feature-box-icon">🎯</div>
                    <div class="feature-box-content">
                        <div class="feature-box-title">مشاوره رایگان</div>
                        <div class="feature-box-text">24/7 پشتیبانی</div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<style>
.category-footer-cta {
    position: relative;
    padding: 5rem 0;
    margin-top: 4rem;
    background: linear-gradient(135deg, var(--category-accent) 0%, var(--category-accent-dark) 100%);
    color: white;
    overflow: hidden;
}

.footer-cta-bg {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    opacity: 0.1;
}

.footer-cta-pattern {
    width: 100%;
    height: 100%;
    background-image: 
        repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.1) 35px, rgba(255,255,255,.1) 70px);
}

.footer-cta-content {
    position: relative;
    z-index: 1;
}

.footer-cta-main {
    text-align: center;
    max-width: 800px;
    margin: 0 auto 3rem;
}

.footer-cta-icon {
    margin-bottom: 1.5rem;
}

.footer-cta-title {
    font-size: 2.5rem;
    font-weight: 800;
    margin-bottom: 1rem;
    line-height: 1.2;
}

.footer-cta-description {
    font-size: 1.25rem;
    opacity: 0.95;
    margin-bottom: 2rem;
    line-height: 1.6;
}

.footer-cta-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    justify-content: center;
}

.cta-btn-phone {
    background: white;
    color: var(--category-accent);
    padding: 1.25rem 2rem;
    font-size: 1.1rem;
}

.cta-btn-phone:hover {
    background: rgba(255,255,255,0.95);
    transform: translateY(-2px);
}

.btn-text {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 0.25rem;
}

.btn-label {
    font-size: 0.9rem;
    opacity: 0.8;
}

.btn-phone {
    font-size: 1.3rem;
    font-weight: 700;
}

.cta-btn-form {
    border: 2px solid white;
    color: white;
    padding: 1.25rem 2rem;
}

.cta-btn-form:hover {
    background: rgba(255,255,255,0.1);
}

.footer-cta-features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 2rem;
    max-width: 1000px;
    margin: 0 auto;
}

.feature-box {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.5rem;
    background: rgba(255,255,255,0.1);
    border-radius: var(--radius-lg);
    backdrop-filter: blur(10px);
}

.feature-box-icon {
    font-size: 2rem;
    flex-shrink: 0;
}

.feature-box-content {
    flex: 1;
}

.feature-box-title {
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 0.25rem;
}

.feature-box-text {
    font-size: 0.9rem;
    opacity: 0.9;
}

@media (max-width: 768px) {
    .footer-cta-title {
        font-size: 1.75rem;
    }
    
    .footer-cta-description {
        font-size: 1rem;
    }
    
    .footer-cta-actions {
        flex-direction: column;
    }
    
    .cta-btn-phone,
    .cta-btn-form {
        width: 100%;
    }
    
    .footer-cta-features {
        grid-template-columns: 1fr;
    }
}
</style>
