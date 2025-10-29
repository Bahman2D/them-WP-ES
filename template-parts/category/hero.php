<?php
/**
 * Template Part: Hero Section
 * 
 * بخش Hero صفحه دسته‌بندی
 * - عنوان و توضیحات دسته
 * - دکمه‌های CTA
 * - آمار سریع
 * 
 * @package Eghbal_Steel
 */

global $post;
$page_title = get_the_title();
$page_excerpt = get_the_excerpt() ?: get_post_meta(get_the_ID(), '_category_excerpt', true);
$category_icon = get_post_meta(get_the_ID(), '_category_icon', true) ?: '⚙️';

// دریافت آلیاژها برای شمارش
$child_alloys = get_children(array(
    'post_parent' => get_the_ID(),
    'post_type' => 'page',
    'post_status' => 'publish',
    'numberposts' => -1
));

$alloys_count = count($child_alloys);
?>

<section class="category-hero">
    <div class="category-hero-bg">
        <div class="category-hero-pattern"></div>
    </div>
    
    <div class="container">
        <div class="category-hero-content">
            
            <!-- آیکون دسته -->
            <div class="category-hero-icon" data-aos="fade-down">
                <?php echo $category_icon; ?>
            </div>

            <!-- عنوان -->
            <h1 class="category-hero-title" data-aos="fade-up" data-aos-delay="100">
                <?php echo esc_html($page_title); ?>
            </h1>

            <!-- توضیحات -->
            <?php if ($page_excerpt) : ?>
                <p class="category-hero-description" data-aos="fade-up" data-aos-delay="200">
                    <?php echo esc_html($page_excerpt); ?>
                </p>
            <?php endif; ?>

            <!-- دکمه‌های CTA -->
            <div class="category-hero-actions" data-aos="fade-up" data-aos-delay="300">
                <a href="#alloys-section" class="btn btn-primary btn-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                    </svg>
                    <span>مشاهده آلیاژها (<?php echo $alloys_count; ?>)</span>
                </a>
                
                <a href="#buy-section" class="btn btn-outline btn-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <span>خرید و مشاوره</span>
                </a>
            </div>

            <!-- آمار سریع -->
            <div class="category-hero-stats" data-aos="fade-up" data-aos-delay="400">
                <div class="hero-stat">
                    <div class="hero-stat-value"><?php echo $alloys_count; ?>+</div>
                    <div class="hero-stat-label">آلیاژ موجود</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-value">24/7</div>
                    <div class="hero-stat-label">پشتیبانی</div>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <div class="hero-stat-value">✓</div>
                    <div class="hero-stat-label">تضمین اصالت</div>
                </div>
            </div>

        </div>
    </div>

    <!-- موج دکوراتیو -->
    <!-- <div class="category-hero-wave">
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none">
            <path d="M0,0 C240,80 480,80 720,40 C960,0 1200,0 1440,40 L1440,120 L0,120 Z" fill="var(--bg-primary)"/>
        </svg>
    </div> -->
</section>
