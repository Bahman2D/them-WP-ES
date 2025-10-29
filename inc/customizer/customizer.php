<?php
/**
 * Customizer Setup
 * 
 * تنظیمات اصلی Customizer قالب
 * 
 * @package Eghbal_Steel
 * @version 1.0.0
 */

// جلوگیری از دسترسی مستقیم
if (!defined('ABSPATH')) {
    exit;
}

/**
 * ثبت تنظیمات Customizer
 * 
 * @param WP_Customize_Manager $wp_customize مدیریت Customizer
 */
function eghbal_customize_register($wp_customize) {
    
    // حذف بخش‌های غیر ضروری پیش‌فرض
    $wp_customize->remove_section('colors');
    $wp_customize->remove_section('background_image');
    
    // Priority برای ترتیب نمایش
    $priority = 10;
    
    /**
     * Panel اصلی قالب
     */
    $wp_customize->add_panel('eghbal_theme_options', array(
        'title' => __('تنظیمات قالب فولاد اقبالی', 'eghbal-steel'),
        'description' => __('تنظیمات سفارشی‌سازی قالب', 'eghbal-steel'),
        'priority' => $priority++,
    ));
}
add_action('customize_register', 'eghbal_customize_register');

/**
 * اضافه کردن CSS سفارشی Customizer
 */
function eghbal_customizer_live_preview() {
    wp_enqueue_script(
        'eghbal-customizer-preview',
        get_template_directory_uri() . '/assets/js/customizer-preview.js',
        array('jquery', 'customize-preview'),
        '1.0.0',
        true
    );
}
add_action('customize_preview_init', 'eghbal_customizer_live_preview');
