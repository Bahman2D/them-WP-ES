<?php
/**
 * Customizer - Colors
 * 
 * تنظیمات رنگ‌های قالب در Customizer
 * 
 * @package Eghbal_Steel
 * @version 1.0.0
 */

// جلوگیری از دسترسی مستقیم
if (!defined('ABSPATH')) {
    exit;
}

/**
 * اضافه کردن تنظیمات رنگ به Customizer
 */
function eghbal_customize_colors($wp_customize) {
    
    /**
     * Section: رنگ‌ها
     */
    $wp_customize->add_section('eghbal_colors', array(
        'title' => __('رنگ‌های قالب', 'eghbal-steel'),
        'description' => __('تنظیم رنگ‌های اصلی قالب', 'eghbal-steel'),
        'panel' => 'eghbal_theme_options',
        'priority' => 10,
    ));
    
    /**
     * Setting & Control: رنگ اصلی (Primary)
     */
    $wp_customize->add_setting('primary_color', array(
        'default' => '#3b82f6',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label' => __('رنگ اصلی', 'eghbal-steel'),
        'description' => __('رنگ اصلی قالب (دکمه‌ها، لینک‌ها)', 'eghbal-steel'),
        'section' => 'eghbal_colors',
        'settings' => 'primary_color',
    )));
    
    /**
     * Setting & Control: رنگ ثانویه (Secondary)
     */
    $wp_customize->add_setting('secondary_color', array(
        'default' => '#64748b',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'secondary_color', array(
        'label' => __('رنگ ثانویه', 'eghbal-steel'),
        'description' => __('رنگ ثانویه قالب (متن‌های ثانویه)', 'eghbal-steel'),
        'section' => 'eghbal_colors',
        'settings' => 'secondary_color',
    )));
    
    /**
     * Setting & Control: رنگ تاکیدی (Accent)
     */
    $wp_customize->add_setting('accent_color', array(
        'default' => '#ff8800',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accent_color', array(
        'label' => __('رنگ تاکیدی', 'eghbal-steel'),
        'description' => __('رنگ برای تاکید و هایلایت', 'eghbal-steel'),
        'section' => 'eghbal_colors',
        'settings' => 'accent_color',
    )));
    
    /**
     * توضیح: رنگ‌های دسته‌ها
     */
    $wp_customize->add_setting('colors_note', array(
        'sanitize_callback' => 'wp_kses_post',
    ));
    
    $wp_customize->add_control(new WP_Customize_Control($wp_customize, 'colors_note', array(
        'label' => '',
        'description' => __('<hr><strong>توجه:</strong> رنگ‌های دسته‌بندی‌ها (فولاد بلبرینگ، فنر، ...) ثابت هستند و از طراحی Design System پیروی می‌کنند.', 'eghbal-steel'),
        'section' => 'eghbal_colors',
        'type' => 'hidden',
    )));
}
add_action('customize_register', 'eghbal_customize_colors');
