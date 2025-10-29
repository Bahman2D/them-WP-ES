<?php
/**
 * Eghbal Steel Theme - Functions
 * 
 * هسته اصلی قالب فولاد اقبالی
 * 
 * @package Eghbal_Steel
 * @version 1.0.0
 */

// جلوگیری از دسترسی مستقیم
if (!defined('ABSPATH')) {
    exit;
}

/**
 * ==========================================
 * 1️⃣ تنظیمات اولیه قالب
 * ==========================================
 */
function eghbal_theme_setup() {
    
    // پشتیبانی از Title Tag
    add_theme_support('title-tag');
    
    // پشتیبانی از تصویر شاخص
    add_theme_support('post-thumbnails');

    // پشتیبانی از خلاصه مطلب
    add_theme_support('post-excerpts');
    
    // سایزهای تصویر سفارشی
    add_image_size('alloy-thumbnail', 400, 300, true);
    add_image_size('blog-card', 600, 400, true);
    add_image_size('hero-slide', 1920, 1080, true);
    add_image_size('category-banner', 1400, 600, true);
    
    // پشتیبانی از HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    
    // پشتیبانی از Custom Logo
    add_theme_support('custom-logo', array(
        'height' => 100,
        'width' => 300,
        'flex-height' => true,
        'flex-width' => true,
    ));
    
    // پشتیبانی از Custom Background
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
    ));
    
    // پشتیبانی از Refresh انتخابی در Customizer
    add_theme_support('customize-selective-refresh-widgets');
    
    // پشتیبانی از فید خودکار
    add_theme_support('automatic-feed-links');
    
    // تنظیم حداکثر عرض محتوا
    if (!isset($content_width)) {
        $content_width = 1400;
    }
}
add_action('after_setup_theme', 'eghbal_theme_setup');

/**
 * ==========================================
 * 2️⃣ بارگذاری استایل‌ها و اسکریپت‌ها
 * ==========================================
 */
function eghbal_enqueue_assets() {
    
    // ✅ CSS Files - به ترتیب اولویت

    // فونت‌های فارسی
    wp_enqueue_style(
        'iran-yekan-fonts',
        get_template_directory_uri() . '/assets/fonts/fontiran.css',
        array(),
        '2.4'
    );

    wp_enqueue_style(
        'eghbal-variables',
        get_template_directory_uri() . '/assets/css/variables.css',
        array(),
        '1.0.0'
    );
    
    wp_enqueue_style(
        'eghbal-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array('eghbal-variables'),
        '1.0.0'
    );
    
    wp_enqueue_style(
        'eghbal-components',
        get_template_directory_uri() . '/assets/css/components.css',
        array('eghbal-main'),
        '1.0.0'
    );
    
    wp_enqueue_style(
        'eghbal-header',
        get_template_directory_uri() . '/assets/css/header.css',
        array('eghbal-main'),
        '1.0.0'
    );
    
    wp_enqueue_style(
        'eghbal-footer',
        get_template_directory_uri() . '/assets/css/footer.css',
        array('eghbal-main'),
        '1.0.0'
    );
    
    // Hero CSS فقط در صفحه اصلی
    if (is_front_page()) {
        wp_enqueue_style(
            'eghbal-hero',
            get_template_directory_uri() . '/assets/css/hero.css',
            array('eghbal-main'),
            '1.0.0'
        );
    }
    
// Category CSS برای صفحات دسته‌بندی
if (is_page_template('page-category.php')) {
    wp_enqueue_style(
        'eghbal-category',
        get_template_directory_uri() . '/assets/css/category.css',
        array('eghbal-main'),
        '1.0.0'
    );
}

    // ✅ JavaScript Files
    wp_enqueue_script(
        'eghbal-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0.0',
        true
    );
    
    wp_enqueue_script(
        'eghbal-theme-toggle',
        get_template_directory_uri() . '/assets/js/theme-toggle.js',
        array(),
        '1.0.0',
        true
    );
    
    wp_enqueue_script(
        'eghbal-menu',
        get_template_directory_uri() . '/assets/js/menu.js',
        array(),
        '1.0.0',
        true
    );
    
    wp_enqueue_script(
        'eghbal-search',
        get_template_directory_uri() . '/assets/js/search.js',
        array(),
        '1.0.0',
        true
    );
    
    // Hero Slider فقط در صفحه اصلی
    if (is_front_page()) {
        wp_enqueue_script(
            'eghbal-hero-slider',
            get_template_directory_uri() . '/assets/js/hero-slider.js',
            array(),
            '1.0.0',
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'eghbal_enqueue_assets');

/**
 * ==========================================
 * 3️⃣ بارگذاری فایل‌های Inc
 * ==========================================
 */

// 🎨 Customizer (پنل تنظیمات)
require get_template_directory() . '/inc/customizer/customizer.php';
require get_template_directory() . '/inc/customizer/colors.php';
require get_template_directory() . '/inc/customizer/logo.php';
require get_template_directory() . '/inc/customizer/hero.php';

// 📋 Menus (منوها)
require get_template_directory() . '/inc/menus/menu-setup.php';
require get_template_directory() . '/inc/menus/menu-walker.php';

// Custom Fields
require get_template_directory() . '/inc/custom-fields/category-fields.php';

// 🧰 Helpers (توابع کمکی)
require get_template_directory() . '/inc/helpers/helpers.php';
require get_template_directory() . '/inc/helpers/color-helper.php';

/**
 * ==========================================
 * 4️⃣ توابع کمکی سریع
 * ==========================================
 */

/**
 * اضافه کردن کلاس به body بر اساس دسته
 */
function eghbal_body_classes($classes) {
    
    // اگر صفحه از نوع page باشه
    if (is_page()) {
        global $post;
        
        // اضافه کردن slug صفحه
        $classes[] = 'page-' . $post->post_name;
        
        // اگر صفحه parent داره، کلاس دسته رو اضافه کن
        if ($post->post_parent) {
            $parent = get_post($post->post_parent);
            if ($parent) {
                $classes[] = 'category-' . $parent->post_name;
            }
        }
    }
    
    // اضافه کردن کلاس front-page
    if (is_front_page()) {
        $classes[] = 'front-page';
    }
    
    return $classes;
}
add_filter('body_class', 'eghbal_body_classes');

/**
 * اضافه کردن متغیرهای رنگی Customizer به head
 */
function eghbal_customizer_css() {
    $primary = get_theme_mod('primary_color', '#3b82f6');
    $secondary = get_theme_mod('secondary_color', '#64748b');
    $accent = get_theme_mod('accent_color', '#ff8800');
    ?>
    <style type="text/css">
        :root {
            --primary: <?php echo esc_attr($primary); ?>;
            --secondary: <?php echo esc_attr($secondary); ?>;
            --accent: <?php echo esc_attr($accent); ?>;
        }
    </style>
    <?php
}
add_action('wp_head', 'eghbal_customizer_css');

/**
 * تنظیم excerpt length
 */
function eghbal_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'eghbal_excerpt_length');

/**
 * تنظیم excerpt more
 */
function eghbal_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'eghbal_excerpt_more');

/**
 * اضافه کردن نوع فایل SVG به آپلود
 */
function eghbal_mime_types($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'eghbal_mime_types');

/**
 * غیرفعال کردن emoji scripts
 */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

/**
 * حذف WP version از head
 */
remove_action('wp_head', 'wp_generator');

/**
 * اضافه کردن async/defer به اسکریپت‌ها
 */
function eghbal_add_async_defer($tag, $handle) {
    // لیست اسکریپت‌هایی که باید defer شوند
    $defer_scripts = array(
        'eghbal-main',
        'eghbal-theme-toggle',
        'eghbal-menu',
        'eghbal-search',
        'eghbal-hero-slider',
    );
    
    if (in_array($handle, $defer_scripts)) {
        return str_replace(' src', ' defer src', $tag);
    }
    
    return $tag;
}
add_filter('script_loader_tag', 'eghbal_add_async_defer', 10, 2);

/**
 * پشتیبانی از RTL
 */
function eghbal_rtl_styles() {
    if (is_rtl()) {
        echo '<style>body { direction: rtl; }</style>';
    }
}
add_action('wp_head', 'eghbal_rtl_styles');
