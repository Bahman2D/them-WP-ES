<?php
/**
 * Color Helper Functions
 * 
 * توابع کمکی برای مدیریت رنگ‌های دسته‌ها
 * 
 * @package Eghbal_Steel
 * @version 1.0.0
 */

// جلوگیری از دسترسی مستقیم
if (!defined('ABSPATH')) {
    exit;
}

/**
 * دریافت تمام رنگ‌های دسته‌ها
 * 
 * @return array آرایه‌ای از رنگ‌های دسته‌بندی‌ها (فقط رنگ accent)
 */
function eghbal_get_category_colors() {
    return array(
        'bearing-steel' => array(
            'accent' => '#2563eb', // آبی فولادی
            'name' => 'فولاد بلبرینگ',
        ),
        'spring-steel' => array(
            'accent' => '#16a34a', // سبز
            'name' => 'فولاد فنر',
        ),
        'nitriding-steel' => array(
            'accent' => '#9333ea', // بنفش
            'name' => 'فولاد نیتراته',
        ),
        'heat-resistant-steel' => array(
            'accent' => '#dc2626', // قرمز
            'name' => 'فولاد مقاوم به حرارت',
        ),
        'other-alloys' => array(
            'accent' => '#64748b', // خاکستری
            'name' => 'فولادهای دیگر',
        ),
    );
}

/**
 * دریافت رنگ accent دسته
 * 
 * @param string $category_slug اسلاگ دسته (مثلاً: bearing-steel)
 * @return string کد رنگ Hex
 */
function eghbal_get_category_color($category_slug) {
    $colors = eghbal_get_category_colors();
    
    if (isset($colors[$category_slug]['accent'])) {
        return $colors[$category_slug]['accent'];
    }
    
    // رنگ پیش‌فرض
    return '#3b82f6';
}

/**
 * دریافت نام دسته به فارسی
 * 
 * @param string $category_slug اسلاگ دسته
 * @return string نام فارسی دسته
 */
function eghbal_get_category_name($category_slug) {
    $colors = eghbal_get_category_colors();
    
    if (isset($colors[$category_slug]['name'])) {
        return $colors[$category_slug]['name'];
    }
    
    return $category_slug;
}

/**
 * اضافه کردن متغیرهای CSS رنگ دسته به head
 * فقط یک رنگ accent برای هر دسته
 */
function eghbal_category_colors_css() {
    if (!is_page()) {
        return;
    }
    
    global $post;
    $category_slug = '';
    
    // تشخیص دسته از slug صفحه یا parent
    if ($post->post_parent) {
        $parent = get_post($post->post_parent);
        if ($parent) {
            $category_slug = $parent->post_name;
        }
    } else {
        // اگر خود صفحه یک دسته است
        $colors = eghbal_get_category_colors();
        if (isset($colors[$post->post_name])) {
            $category_slug = $post->post_name;
        }
    }
    
    if (!$category_slug) {
        return;
    }
    
    $accent = eghbal_get_category_color($category_slug);
    
    ?>
    <style type="text/css">
        :root {
            --category-accent: <?php echo esc_attr($accent); ?>;
        }
    </style>
    <?php
}
add_action('wp_head', 'eghbal_category_colors_css');
