<?php
/**
 * Front Page Template
 * 
 * صفحه اصلی با Hero Slider
 * 
 * @package Eghbal_Steel
 * @version 1.0.0
 */

get_header(); ?>

<!-- Hero Slider -->
<?php get_template_part('template-parts/home/hero-slider'); ?>

<!-- محتوای اصلی صفحه -->
<main class="site-main" id="main">
    
    <!-- بخش معرفی -->
    <section class="content-section">
        <div class="container">
            <h2 class="section-title">محصولات و خدمات ما</h2>
            <p style="text-align: center; color: var(--text-secondary); max-width: 700px; margin: 0 auto;">
                اینجا می‌تونید بخش‌های مختلف صفحه اصلی رو اضافه کنید: دسته‌بندی‌ها، آلیاژهای پرفروش، بلاگ و...
            </p>
        </div>
    </section>

    <!-- در Phase 2 بخش‌های زیر اضافه میشن:
        - 4 دسته اصلی (با کارت‌های رنگی)
        - ویژگی‌های ما
        - آلیاژهای پرفروش
        - بنر انتخابگر
        - آخرین مقالات بلاگ
    -->

</main>

<?php get_footer(); ?>
