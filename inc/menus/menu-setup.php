<?php
/**
 * Menu Setup
 * 
 * ثبت و تنظیم منوهای قالب
 * 
 * @package Eghbal_Steel
 * @version 1.0.0
 */

// جلوگیری از دسترسی مستقیم
if (!defined('ABSPATH')) {
    exit;
}

/**
 * ثبت منوهای قالب
 */
function eghbal_register_menus() {
    register_nav_menus(array(
        'primary' => __('منوی اصلی', 'eghbal-steel'),
        'footer-1' => __('منوی فوتر 1', 'eghbal-steel'),
        'footer-2' => __('منوی فوتر 2', 'eghbal-steel'),
        'mobile' => __('منوی موبایل', 'eghbal-steel'),
    ));
}
add_action('init', 'eghbal_register_menus');

/**
 * اضافه کردن کلاس فعال به آیتم منوی فعلی
 */
function eghbal_active_menu_class($classes, $item, $args) {
    if (in_array('current-menu-item', $classes) || in_array('current-page-ancestor', $classes)) {
        $classes[] = 'active';
    }
    
    return $classes;
}
add_filter('nav_menu_css_class', 'eghbal_active_menu_class', 10, 3);

/**
 * اضافه کردن aria-current به لینک فعال
 */
function eghbal_menu_link_attributes($atts, $item, $args) {
    if (in_array('current-menu-item', $item->classes)) {
        $atts['aria-current'] = 'page';
    }
    
    return $atts;
}
add_filter('nav_menu_link_attributes', 'eghbal_menu_link_attributes', 10, 3);
