<?php
/**
 * Customizer - Hero Slider
 * 
 * تنظیمات Hero Slider صفحه اصلی در Customizer
 * 
 * @package Eghbal_Steel
 * @version 1.0.0
 */

// جلوگیری از دسترسی مستقیم
if (!defined('ABSPATH')) {
    exit;
}

/**
 * اضافه کردن تنظیمات Hero به Customizer
 */
function eghbal_customize_hero($wp_customize) {
    
    /**
     * Section: Hero Slider
     */
    $wp_customize->add_section('eghbal_hero', array(
        'title' => __('Hero Slider صفحه اصلی', 'eghbal-steel'),
        'description' => __('تنظیمات 3 اسلاید Hero صفحه اصلی', 'eghbal-steel'),
        'panel' => 'eghbal_theme_options',
        'priority' => 30,
    ));
    
    // تنظیمات 3 اسلاید
    for ($i = 1; $i <= 3; $i++) {
        eghbal_add_hero_slide_settings($wp_customize, $i);
    }
}
add_action('customize_register', 'eghbal_customize_hero');

/**
 * اضافه کردن تنظیمات یک اسلاید
 * 
 * @param WP_Customize_Manager $wp_customize
 * @param int $slide_number شماره اسلاید
 */
function eghbal_add_hero_slide_settings($wp_customize, $slide_number) {
    
    // عنوان‌های پیش‌فرض
    $default_titles = array(
        1 => 'تامین‌کننده فولادهای آلیاژی صنعتی',
        2 => 'کیفیت برتر، قیمت مناسب',
        3 => 'آموزش و مشاوره تخصصی',
    );
    
    $default_texts = array(
        1 => 'بیش از 40 سال تجربه در تامین انواع فولادهای بلبرینگ، فنر، نیتراته و مقاوم به حرارت با بالاترین کیفیت',
        2 => 'تضمین اصالت و کیفیت تمامی محصولات با گواهینامه‌های معتبر بین‌المللی',
        3 => 'راهنمایی کامل در انتخاب بهترین فولاد برای پروژه شما توسط کارشناسان مجرب',
    );
    
    $default_gradients = array(
        1 => array('start' => '#667eea', 'end' => '#764ba2'),
        2 => array('start' => '#f093fb', 'end' => '#f5576c'),
        3 => array('start' => '#4facfe', 'end' => '#00f2fe'),
    );
    
    /**
     * جداکننده
     */
    $wp_customize->add_setting("hero_slide_{$slide_number}_separator", array(
        'sanitize_callback' => 'wp_kses_post',
    ));
    
    $wp_customize->add_control(new WP_Customize_Control($wp_customize, "hero_slide_{$slide_number}_separator", array(
        'label' => sprintf(__('اسلاید %d', 'eghbal-steel'), $slide_number),
        'description' => '<hr>',
        'section' => 'eghbal_hero',
        'type' => 'hidden',
    )));
    
    /**
     * عنوان اسلاید
     */
    $wp_customize->add_setting("hero_slide_{$slide_number}_title", array(
        'default' => $default_titles[$slide_number],
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control("hero_slide_{$slide_number}_title", array(
        'label' => __('عنوان', 'eghbal-steel'),
        'section' => 'eghbal_hero',
        'type' => 'text',
    ));
    
    /**
     * متن اسلاید
     */
    $wp_customize->add_setting("hero_slide_{$slide_number}_text", array(
        'default' => $default_texts[$slide_number],
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control("hero_slide_{$slide_number}_text", array(
        'label' => __('متن توضیحات', 'eghbal-steel'),
        'section' => 'eghbal_hero',
        'type' => 'textarea',
    ));
    
    /**
     * دکمه 1 - متن
     */
    $wp_customize->add_setting("hero_slide_{$slide_number}_btn1_text", array(
        'default' => ($slide_number == 1) ? 'مشاهده محصولات' : (($slide_number == 2) ? 'لیست موجودی انبار' : 'آموزشگاه مواد'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control("hero_slide_{$slide_number}_btn1_text", array(
        'label' => __('متن دکمه 1', 'eghbal-steel'),
        'section' => 'eghbal_hero',
        'type' => 'text',
    ));
    
    /**
     * دکمه 1 - لینک
     */
    $wp_customize->add_setting("hero_slide_{$slide_number}_btn1_link", array(
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control("hero_slide_{$slide_number}_btn1_link", array(
        'label' => __('لینک دکمه 1', 'eghbal-steel'),
        'section' => 'eghbal_hero',
        'type' => 'url',
    ));
    
    /**
     * دکمه 2 - متن
     */
    $wp_customize->add_setting("hero_slide_{$slide_number}_btn2_text", array(
        'default' => ($slide_number == 1) ? 'انتخابگر هوشمند آلیاژ' : (($slide_number == 2) ? 'درخواست مشاوره رایگان' : 'درباره ما'),
        'sanitize_callback' => 'sanitize_text_field',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control("hero_slide_{$slide_number}_btn2_text", array(
        'label' => __('متن دکمه 2', 'eghbal-steel'),
        'section' => 'eghbal_hero',
        'type' => 'text',
    ));
    
    /**
     * دکمه 2 - لینک
     */
    $wp_customize->add_setting("hero_slide_{$slide_number}_btn2_link", array(
        'default' => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control("hero_slide_{$slide_number}_btn2_link", array(
        'label' => __('لینک دکمه 2', 'eghbal-steel'),
        'section' => 'eghbal_hero',
        'type' => 'url',
    ));
    
    /**
     * رنگ گرادینت شروع
     */
    $wp_customize->add_setting("hero_slide_{$slide_number}_gradient_start", array(
        'default' => $default_gradients[$slide_number]['start'],
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, "hero_slide_{$slide_number}_gradient_start", array(
        'label' => __('رنگ گرادینت (شروع)', 'eghbal-steel'),
        'section' => 'eghbal_hero',
        'settings' => "hero_slide_{$slide_number}_gradient_start",
    )));
    
    /**
     * رنگ گرادینت پایان
     */
    $wp_customize->add_setting("hero_slide_{$slide_number}_gradient_end", array(
        'default' => $default_gradients[$slide_number]['end'],
        'sanitize_callback' => 'sanitize_hex_color',
        'transport' => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, "hero_slide_{$slide_number}_gradient_end", array(
        'label' => __('رنگ گرادینت (پایان)', 'eghbal-steel'),
        'section' => 'eghbal_hero',
        'settings' => "hero_slide_{$slide_number}_gradient_end",
    )));
}
