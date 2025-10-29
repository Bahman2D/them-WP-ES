<?php
/**
 * Template Part: Hero Slider
 * 
 * اسلایدر Hero صفحه اصلی - 3 اسلایدی قابل ویرایش از Customizer
 * 
 * @package Eghbal_Steel
 * @version 1.0.0
 */
?>

<section class="hero-slider" role="banner">
    
    <!-- اسلاید 1 -->
    <div class="hero-slide active hero-slide-1" 
         style="background: linear-gradient(135deg, <?php echo get_theme_mod('hero_slide_1_gradient_start', '#667eea'); ?>, <?php echo get_theme_mod('hero_slide_1_gradient_end', '#764ba2'); ?>);">
        <div class="hero-content">
            <h1><?php echo get_theme_mod('hero_slide_1_title', 'تامین‌کننده فولادهای آلیاژی صنعتی'); ?></h1>
            <p><?php echo get_theme_mod('hero_slide_1_text', 'بیش از 40 سال تجربه در تامین انواع فولادهای بلبرینگ، فنر، نیتراته و مقاوم به حرارت با بالاترین کیفیت'); ?></p>
            <div class="hero-buttons">
                <a href="<?php echo esc_url(get_theme_mod('hero_slide_1_btn1_link', '#')); ?>" class="btn btn-white">
                    <?php echo get_theme_mod('hero_slide_1_btn1_text', 'مشاهده محصولات'); ?>
                </a>
                <a href="<?php echo esc_url(get_theme_mod('hero_slide_1_btn2_link', '#')); ?>" class="btn btn-outline">
                    <?php echo get_theme_mod('hero_slide_1_btn2_text', 'انتخابگر هوشمند آلیاژ'); ?>
                </a>
            </div>
        </div>
    </div>

    <!-- اسلاید 2 -->
    <div class="hero-slide hero-slide-2" 
         style="background: linear-gradient(135deg, <?php echo get_theme_mod('hero_slide_2_gradient_start', '#f093fb'); ?>, <?php echo get_theme_mod('hero_slide_2_gradient_end', '#f5576c'); ?>);">
        <div class="hero-content">
            <h1><?php echo get_theme_mod('hero_slide_2_title', 'کیفیت برتر، قیمت مناسب'); ?></h1>
            <p><?php echo get_theme_mod('hero_slide_2_text', 'تضمین اصالت و کیفیت تمامی محصولات با گواهینامه‌های معتبر بین‌المللی'); ?></p>
            <div class="hero-buttons">
                <a href="<?php echo esc_url(get_theme_mod('hero_slide_2_btn1_link', '#')); ?>" class="btn btn-white">
                    <?php echo get_theme_mod('hero_slide_2_btn1_text', 'لیست موجودی انبار'); ?>
                </a>
                <a href="<?php echo esc_url(get_theme_mod('hero_slide_2_btn2_link', '#')); ?>" class="btn btn-outline">
                    <?php echo get_theme_mod('hero_slide_2_btn2_text', 'درخواست مشاوره رایگان'); ?>
                </a>
            </div>
        </div>
    </div>

    <!-- اسلاید 3 -->
    <div class="hero-slide hero-slide-3" 
         style="background: linear-gradient(135deg, <?php echo get_theme_mod('hero_slide_3_gradient_start', '#4facfe'); ?>, <?php echo get_theme_mod('hero_slide_3_gradient_end', '#00f2fe'); ?>);">
        <div class="hero-content">
            <h1><?php echo get_theme_mod('hero_slide_3_title', 'آموزش و مشاوره تخصصی'); ?></h1>
            <p><?php echo get_theme_mod('hero_slide_3_text', 'راهنمایی کامل در انتخاب بهترین فولاد برای پروژه شما توسط کارشناسان مجرب'); ?></p>
            <div class="hero-buttons">
                <a href="<?php echo esc_url(get_theme_mod('hero_slide_3_btn1_link', '#')); ?>" class="btn btn-white">
                    <?php echo get_theme_mod('hero_slide_3_btn1_text', 'آموزشگاه مواد'); ?>
                </a>
                <a href="<?php echo esc_url(get_theme_mod('hero_slide_3_btn2_link', '#')); ?>" class="btn btn-outline">
                    <?php echo get_theme_mod('hero_slide_3_btn2_text', 'درباره ما'); ?>
                </a>
            </div>
        </div>
    </div>

    <!-- فلش راست (بعدی) -->
    <button class="hero-arrow hero-arrow-right" id="heroNext" aria-label="اسلاید بعدی">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/>
        </svg>
    </button>

    <!-- فلش چپ (قبلی) -->
    <button class="hero-arrow hero-arrow-left" id="heroPrev" aria-label="اسلاید قبلی">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
        </svg>
    </button>

    <!-- Navigation Dots -->
    <div class="hero-nav" role="tablist" aria-label="انتخاب اسلاید">
        <button class="hero-nav-dot active" data-slide="0" role="tab" aria-label="اسلاید 1"></button>
        <button class="hero-nav-dot" data-slide="1" role="tab" aria-label="اسلاید 2"></button>
        <button class="hero-nav-dot" data-slide="2" role="tab" aria-label="اسلاید 3"></button>
    </div>

</section>
