<?php
/**
 * Customizer - Logo
 * 
 * تنظیمات لوگو قالب در Customizer
 * 
 * @package Eghbal_Steel
 * @version 1.0.0
 */

// جلوگیری از دسترسی مستقیم
if (!defined('ABSPATH')) {
    exit;
}

/**
 * اضافه کردن تنظیمات لوگو به Customizer
 */
function eghbal_customize_logo($wp_customize) {
    
    /**
     * Section: لوگو
     */
    $wp_customize->add_section('eghbal_logo', array(
        'title' => __('لوگوی سایت', 'eghbal-steel'),
        'description' => __('آپلود لوگوی روشن و تیره برای حالت‌های شب و روز', 'eghbal-steel'),
        'panel' => 'eghbal_theme_options',
        'priority' => 20,
    ));
    
    /**
     * Setting & Control: لوگو روشن (Light)
     */
    $wp_customize->add_setting('logo_light', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'logo_light', array(
        'label' => __('لوگو روشن', 'eghbal-steel'),
        'description' => __('لوگویی که در حالت روز (Light Mode) نمایش داده می‌شود', 'eghbal-steel'),
        'section' => 'eghbal_logo',
        'settings' => 'logo_light',
        'button_labels' => array(
            'select' => __('انتخاب لوگو', 'eghbal-steel'),
            'change' => __('تغییر لوگو', 'eghbal-steel'),
            'remove' => __('حذف لوگو', 'eghbal-steel'),
        ),
    )));
    
    /**
     * Setting & Control: لوگو تیره (Dark)
     */
    $wp_customize->add_setting('logo_dark', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'logo_dark', array(
        'label' => __('لوگو تیره', 'eghbal-steel'),
        'description' => __('لوگویی که در حالت شب (Dark Mode) نمایش داده می‌شود', 'eghbal-steel'),
        'section' => 'eghbal_logo',
        'settings' => 'logo_dark',
        'button_labels' => array(
            'select' => __('انتخاب لوگو', 'eghbal-steel'),
            'change' => __('تغییر لوگو', 'eghbal-steel'),
            'remove' => __('حذف لوگو', 'eghbal-steel'),
        ),
    )));
    
    /**
     * راهنما
     */
    $wp_customize->add_setting('logo_note', array(
        'sanitize_callback' => 'wp_kses_post',
    ));
    
    $wp_customize->add_control(new WP_Customize_Control($wp_customize, 'logo_note', array(
        'label' => '',
        'description' => __('<hr><strong>توصیه:</strong><br>• اندازه پیشنهادی: 300×100 پیکسل<br>• فرمت: PNG یا SVG برای شفافیت<br>• اگر لوگوی تیره آپلود نشود، لوگوی روشن در هر دو حالت نمایش داده می‌شود', 'eghbal-steel'),
        'section' => 'eghbal_logo',
        'type' => 'hidden',
    )));
}
add_action('customize_register', 'eghbal_customize_logo');
