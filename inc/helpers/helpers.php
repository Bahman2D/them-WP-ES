<?php
/**
 * Helper Functions
 * 
 * توابع کمکی عمومی قالب
 * 
 * @package Eghbal_Steel
 * @version 1.0.0
 */

// جلوگیری از دسترسی مستقیم
if (!defined('ABSPATH')) {
    exit;
}

/**
 * دریافت URL فایل Asset
 * 
 * @param string $path مسیر نسبی فایل
 * @return string URL کامل
 */
function eghbal_asset($path) {
    return get_template_directory_uri() . '/' . ltrim($path, '/');
}

/**
 * نمایش SVG Icon
 * 
 * @param string $name نام آیکون
 * @param string $class کلاس CSS (اختیاری)
 * @return string کد SVG
 */
function eghbal_svg_icon($name, $class = '') {
    $icons = array(
        'search' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="' . esc_attr($class) . '"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>',
        'menu' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="' . esc_attr($class) . '"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>',
        'close' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="' . esc_attr($class) . '"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>',
        'arrow-left' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="' . esc_attr($class) . '"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>',
        'arrow-right' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="' . esc_attr($class) . '"><path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z"/></svg>',
    );
    
    return isset($icons[$name]) ? $icons[$name] : '';
}

/**
 * محاسبه زمان خواندن مقاله
 * 
 * @param string $content محتوای مقاله
 * @return int زمان تقریبی به دقیقه
 */
function eghbal_reading_time($content = '') {
    if (empty($content)) {
        $content = get_the_content();
    }
    
    $word_count = str_word_count(strip_tags($content));
    $minutes = ceil($word_count / 200); // فرض: 200 کلمه در دقیقه
    
    return $minutes;
}

/**
 * Sanitize ورودی‌های کاربر
 * 
 * @param string $input ورودی
 * @return string خروجی تمیز شده
 */
function eghbal_sanitize_input($input) {
    return sanitize_text_field(trim($input));
}

/**
 * چک کردن فعال بودن Dark Mode
 * 
 * @return bool
 */
function eghbal_is_dark_mode() {
    // می‌توان از cookie یا user meta استفاده کرد
    return isset($_COOKIE['theme']) && $_COOKIE['theme'] === 'dark';
}

/**
 * فرمت کردن قیمت به تومان
 * 
 * @param int $price قیمت
 * @return string قیمت فرمت شده
 */
function eghbal_format_price($price) {
    return number_format($price) . ' تومان';
}

/**
 * دریافت تصویر پیش‌فرض
 * 
 * @return string URL تصویر پیش‌فرض
 */
function eghbal_default_thumbnail() {
    return get_template_directory_uri() . '/assets/images/placeholder.jpg';
}

/**
 * تولید Breadcrumb ساده
 * 
 * @return string کد HTML Breadcrumb
 */
function eghbal_breadcrumb() {
    if (is_front_page()) {
        return '';
    }
    
    $output = '<nav class="breadcrumb" aria-label="breadcrumb">';
    $output .= '<a href="' . home_url('/') . '">خانه</a>';
    $output .= '<span class="breadcrumb-separator">/</span>';
    
    if (is_category() || is_single()) {
        $category = get_the_category();
        if (!empty($category)) {
            $output .= '<a href="' . get_category_link($category[0]->term_id) . '">' . $category[0]->name . '</a>';
            if (is_single()) {
                $output .= '<span class="breadcrumb-separator">/</span>';
                $output .= '<span class="breadcrumb-current">' . get_the_title() . '</span>';
            }
        }
    } elseif (is_page()) {
        global $post;
        if ($post->post_parent) {
            $parent = get_post($post->post_parent);
            $output .= '<a href="' . get_permalink($parent) . '">' . $parent->post_title . '</a>';
            $output .= '<span class="breadcrumb-separator">/</span>';
        }
        $output .= '<span class="breadcrumb-current">' . get_the_title() . '</span>';
    } elseif (is_search()) {
        $output .= '<span class="breadcrumb-current">نتایج جستجو: ' . get_search_query() . '</span>';
    } elseif (is_404()) {
        $output .= '<span class="breadcrumb-current">صفحه یافت نشد</span>';
    }
    
    $output .= '</nav>';
    
    return $output;
}

/**
 * نمایش پیغام هشدار
 * 
 * @param string $message پیغام
 * @param string $type نوع (success, error, warning, info)
 * @return string کد HTML
 */
function eghbal_alert($message, $type = 'info') {
    $class = 'alert alert-' . esc_attr($type);
    return '<div class="' . $class . '">' . esc_html($message) . '</div>';
}

/**
 * کوتاه کردن متن
 * 
 * @param string $text متن
 * @param int $length طول مورد نظر
 * @param string $more متن ادامه
 * @return string متن کوتاه شده
 */
function eghbal_truncate($text, $length = 100, $more = '...') {
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    
    return mb_substr($text, 0, $length) . $more;
}
