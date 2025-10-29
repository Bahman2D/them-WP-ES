<?php
/**
 * Custom Fields Configuration for Category Pages - FIXED VERSION
 * 
 * تنظیمات Custom Fields برای صفحات دسته‌بندی و آلیاژ
 * نسخه اصلاح شده - تست شده و کار می‌کند!
 * 
 * نیازمند پلاگین: Advanced Custom Fields (ACF)
 * 
 * @package Eghbal_Steel
 * @version 1.0.1 - FIXED
 */

// جلوگیری از دسترسی مستقیم
if (!defined('ABSPATH')) {
    exit;
}

/**
 * ثبت Custom Fields برای صفحات دسته‌بندی
 */
function eghbal_register_category_fields() {
    
    // بررسی وجود ACF
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    
    // ========================================
    // 1️⃣ فیلدهای صفحه دسته‌بندی (Parent)
    // ========================================
    acf_add_local_field_group(array(
        'key' => 'group_category_settings',
        'title' => '⚙️ تنظیمات دسته‌بندی فولاد',
        'fields' => array(
            
            // تب: تنظیمات عمومی
            array(
                'key' => 'field_category_general_tab',
                'label' => '🎨 تنظیمات عمومی',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            
            array(
                'key' => 'field_category_accent_color',
                'label' => 'رنگ اختصاصی دسته',
                'name' => '_category_accent_color',
                'type' => 'color_picker',
                'instructions' => 'رنگ اصلی این دسته که در Hero، دکمه‌ها و ... استفاده می‌شود',
                'default_value' => '#3b82f6',
                'enable_opacity' => 0,
                'return_format' => 'string',
            ),
            
            array(
                'key' => 'field_category_icon',
                'label' => 'آیکون دسته',
                'name' => '_category_icon',
                'type' => 'text',
                'instructions' => 'ایموجی یا آیکون نمایشی (مثل: ⚙️ 🌀 🔩 🔥)',
                'default_value' => '⚙️',
                'maxlength' => 5,
                'placeholder' => '⚙️',
            ),
            
            array(
                'key' => 'field_category_excerpt',
                'label' => 'توضیحات کوتاه',
                'name' => '_category_excerpt',
                'type' => 'textarea',
                'instructions' => 'توضیحات کوتاه برای Hero و متا دیسکریپشن (حداکثر 200 کاراکتر)',
                'rows' => 3,
                'maxlength' => 200,
                'new_lines' => '',
            ),
            
            array(
                'key' => 'field_applications_count',
                'label' => 'تعداد کاربردها',
                'name' => '_applications_count',
                'type' => 'text',
                'instructions' => 'مثال: 10+ یا 15+',
                'default_value' => '10+',
                'placeholder' => '10+',
            ),
            
            array(
                'key' => 'field_industries_count',
                'label' => 'تعداد صنایع',
                'name' => '_industries_count',
                'type' => 'text',
                'instructions' => 'مثال: 15+ یا 20+',
                'default_value' => '15+',
                'placeholder' => '15+',
            ),
            
            // تب: ویژگی‌ها
            array(
                'key' => 'field_category_features_tab',
                'label' => '✨ ویژگی‌های برجسته',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            
            array(
                'key' => 'field_category_features',
                'label' => 'ویژگی‌های برجسته',
                'name' => '_category_features',
                'type' => 'repeater',
                'instructions' => 'ویژگی‌های این دسته (حداکثر 6 مورد)',
                'min' => 0,
                'max' => 6,
                'layout' => 'block',
                'button_label' => '➕ افزودن ویژگی',
                'sub_fields' => array(
                    array(
                        'key' => 'field_feature_icon',
                        'label' => 'آیکون',
                        'name' => 'icon',
                        'type' => 'text',
                        'default_value' => '⭐',
                        'wrapper' => array('width' => '20'),
                    ),
                    array(
                        'key' => 'field_feature_title',
                        'label' => 'عنوان',
                        'name' => 'title',
                        'type' => 'text',
                        'required' => 1,
                        'wrapper' => array('width' => '35'),
                    ),
                    array(
                        'key' => 'field_feature_description',
                        'label' => 'توضیحات',
                        'name' => 'description',
                        'type' => 'textarea',
                        'rows' => 2,
                        'wrapper' => array('width' => '45'),
                    ),
                ),
            ),
            
            // تب: کاربردها
            array(
                'key' => 'field_category_applications_tab',
                'label' => '🎯 کاربردها و صنایع',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            
            array(
                'key' => 'field_category_applications',
                'label' => 'کاربردها و صنایع',
                'name' => '_category_applications',
                'type' => 'repeater',
                'instructions' => 'کاربردهای این دسته (حداکثر 8 مورد)',
                'min' => 0,
                'max' => 8,
                'layout' => 'block',
                'button_label' => '➕ افزودن کاربرد',
                'sub_fields' => array(
                    array(
                        'key' => 'field_application_icon',
                        'label' => 'آیکون',
                        'name' => 'icon',
                        'type' => 'text',
                        'default_value' => '🏭',
                        'wrapper' => array('width' => '15'),
                    ),
                    array(
                        'key' => 'field_application_title',
                        'label' => 'عنوان',
                        'name' => 'title',
                        'type' => 'text',
                        'required' => 1,
                        'wrapper' => array('width' => '35'),
                    ),
                    array(
                        'key' => 'field_application_description',
                        'label' => 'توضیحات',
                        'name' => 'description',
                        'type' => 'textarea',
                        'rows' => 2,
                        'wrapper' => array('width' => '50'),
                    ),
                ),
            ),
            
            // تب: نکات خرید
            array(
                'key' => 'field_buying_tips_tab',
                'label' => '✅ نکات مهم خرید',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            
            array(
                'key' => 'field_buying_tips',
                'label' => 'نکات مهم در خرید',
                'name' => '_buying_tips',
                'type' => 'repeater',
                'instructions' => 'نکات مهم برای خریداران (حداکثر 6 مورد)',
                'min' => 0,
                'max' => 6,
                'layout' => 'block',
                'button_label' => '➕ افزودن نکته',
                'sub_fields' => array(
                    array(
                        'key' => 'field_tip_title',
                        'label' => 'عنوان',
                        'name' => 'title',
                        'type' => 'text',
                        'required' => 1,
                        'wrapper' => array('width' => '40'),
                    ),
                    array(
                        'key' => 'field_tip_description',
                        'label' => 'توضیحات',
                        'name' => 'description',
                        'type' => 'textarea',
                        'rows' => 2,
                        'wrapper' => array('width' => '60'),
                    ),
                ),
            ),
            
            // تب: FAQ
            array(
                'key' => 'field_faq_tab',
                'label' => '❓ سوالات متداول',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            
            array(
                'key' => 'field_faq_items',
                'label' => 'سوالات متداول (FAQ)',
                'name' => '_faq_items',
                'type' => 'repeater',
                'instructions' => 'سوالات متداول درباره این دسته',
                'min' => 0,
                'max' => 10,
                'layout' => 'block',
                'button_label' => '➕ افزودن سوال',
                'sub_fields' => array(
                    array(
                        'key' => 'field_faq_question',
                        'label' => 'سوال',
                        'name' => 'question',
                        'type' => 'text',
                        'required' => 1,
                    ),
                    array(
                        'key' => 'field_faq_answer',
                        'label' => 'پاسخ',
                        'name' => 'answer',
                        'type' => 'textarea',
                        'rows' => 3,
                        'required' => 1,
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-category.php',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
    ));
    
    // ========================================
    // 2️⃣ فیلدهای صفحات آلیاژ (Child) - FIXED
    // ========================================
    acf_add_local_field_group(array(
        'key' => 'group_alloy_specifications',
        'title' => '🔧 مشخصات آلیاژ',
        'fields' => array(
            
            // تب: اطلاعات عمومی
            array(
                'key' => 'field_alloy_general_tab',
                'label' => '📋 اطلاعات عمومی',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            
            array(
                'key' => 'field_din_number',
                'label' => 'شماره DIN',
                'name' => '_din_number',
                'type' => 'text',
                'instructions' => 'مثال: 1.3505',
                'placeholder' => '1.3505',
            ),
            
            array(
                'key' => 'field_material_number',
                'label' => 'شماره ماده',
                'name' => '_material_number',
                'type' => 'text',
                'instructions' => 'مثال: 100Cr6',
                'placeholder' => '100Cr6',
            ),
            
            array(
                'key' => 'field_common_name',
                'label' => 'نام رایج',
                'name' => '_common_name',
                'type' => 'text',
                'instructions' => 'نام رایج فارسی یا انگلیسی',
                'placeholder' => 'فولاد بلبرینگ استاندارد',
            ),
            
            array(
                'key' => 'field_is_popular',
                'label' => 'آلیاژ محبوب',
                'name' => '_is_popular',
                'type' => 'true_false',
                'instructions' => 'آیا این آلیاژ جزو محبوب‌ترین‌هاست؟',
                'ui' => 1,
                'ui_on_text' => 'بله',
                'ui_off_text' => 'خیر',
            ),
            
            array(
                'key' => 'field_stock_status',
                'label' => 'وضعیت موجودی',
                'name' => '_stock_status',
                'type' => 'select',
                'choices' => array(
                    'in-stock' => '✅ موجود در انبار',
                    'on-order' => '🔄 موجود به زودی',
                    'custom' => '📋 سفارشی',
                ),
                'default_value' => 'in-stock',
                'allow_null' => 0,
                'return_format' => 'value',
            ),
            
            // تب: ترکیب شیمیایی
            array(
                'key' => 'field_chemical_tab',
                'label' => '🧪 ترکیب شیمیایی',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            
            array(
                'key' => 'field_chemical_carbon',
                'label' => 'کربن (C) %',
                'name' => '_chemical_carbon',
                'type' => 'text',
                'instructions' => 'مثال: 0.95-1.05',
                'placeholder' => '0.95-1.05',
            ),
            
            array(
                'key' => 'field_chemical_chromium',
                'label' => 'کروم (Cr) %',
                'name' => '_chemical_chromium',
                'type' => 'text',
                'placeholder' => '1.40-1.60',
            ),
            
            array(
                'key' => 'field_chemical_manganese',
                'label' => 'منگنز (Mn) %',
                'name' => '_chemical_manganese',
                'type' => 'text',
                'placeholder' => '0.25-0.45',
            ),
            
            array(
                'key' => 'field_chemical_silicon',
                'label' => 'سیلیسیوم (Si) %',
                'name' => '_chemical_silicon',
                'type' => 'text',
                'placeholder' => '0.15-0.35',
            ),
            
            array(
                'key' => 'field_chemical_nickel',
                'label' => 'نیکل (Ni) %',
                'name' => '_chemical_nickel',
                'type' => 'text',
            ),
            
            array(
                'key' => 'field_chemical_molybdenum',
                'label' => 'مولیبدن (Mo) %',
                'name' => '_chemical_molybdenum',
                'type' => 'text',
            ),
            
            array(
                'key' => 'field_chemical_phosphorus',
                'label' => 'فسفر (P) %',
                'name' => '_chemical_phosphorus',
                'type' => 'text',
                'placeholder' => '≤0.025',
            ),
            
            array(
                'key' => 'field_chemical_sulfur',
                'label' => 'گوگرد (S) %',
                'name' => '_chemical_sulfur',
                'type' => 'text',
                'placeholder' => '≤0.015',
            ),
            
            // تب: خواص مکانیکی
            array(
                'key' => 'field_mechanical_tab',
                'label' => '⚙️ خواص مکانیکی',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            
            array(
                'key' => 'field_mechanical_tensile_strength',
                'label' => 'استحکام کششی (MPa)',
                'name' => '_mechanical_tensile_strength',
                'type' => 'text',
                'instructions' => 'مثال: 800-1000',
                'placeholder' => '800-1000',
            ),
            
            array(
                'key' => 'field_mechanical_yield_strength',
                'label' => 'تنش تسلیم (MPa)',
                'name' => '_mechanical_yield_strength',
                'type' => 'text',
                'placeholder' => '500-650',
            ),
            
            array(
                'key' => 'field_mechanical_hardness',
                'label' => 'سختی (HRC)',
                'name' => '_mechanical_hardness',
                'type' => 'text',
                'instructions' => 'مثال: 60-65',
                'placeholder' => '60-65',
            ),
            
            array(
                'key' => 'field_mechanical_elongation',
                'label' => 'ازدیاد طول (%)',
                'name' => '_mechanical_elongation',
                'type' => 'text',
                'placeholder' => '≥10',
            ),
            
            // تب: کاربردها
            array(
                'key' => 'field_applications_tab',
                'label' => '🎯 کاربردها',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            
            array(
                'key' => 'field_applications',
                'label' => 'کاربردهای اصلی',
                'name' => '_applications',
                'type' => 'textarea',
                'instructions' => 'هر کاربرد در یک خط (یا با ویرگول جدا کنید)',
                'rows' => 4,
                'placeholder' => "یاتاقان‌های صنعتی\nصنعت خودرو\nصنایع هوایی",
            ),
            
            // تب: معادل‌های بین‌المللی
            array(
                'key' => 'field_equivalents_tab',
                'label' => '🌍 معادل‌های بین‌المللی',
                'name' => '',
                'type' => 'tab',
                'placement' => 'top',
            ),
            
            array(
                'key' => 'field_equivalent_aisi',
                'label' => 'معادل AISI',
                'name' => '_equivalent_aisi',
                'type' => 'text',
                'instructions' => 'مثال: SAE 52100',
                'placeholder' => 'SAE 52100',
            ),
            
            array(
                'key' => 'field_equivalent_jis',
                'label' => 'معادل JIS',
                'name' => '_equivalent_jis',
                'type' => 'text',
                'instructions' => 'مثال: SUJ2',
                'placeholder' => 'SUJ2',
            ),
            
            array(
                'key' => 'field_equivalent_bs',
                'label' => 'معادل BS',
                'name' => '_equivalent_bs',
                'type' => 'text',
                'placeholder' => '535A99',
            ),
            
            array(
                'key' => 'field_equivalent_astm',
                'label' => 'معادل ASTM',
                'name' => '_equivalent_astm',
                'type' => 'text',
                'placeholder' => 'A295',
            ),
        ),
        // ✅ FIXED: استفاده از page_parent به جای page_type
        'location' => array(
            array(
                array(
                    'param' => 'page_parent',
                    'operator' => '!=',
                    'value' => '0',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
    ));
}
add_action('acf/init', 'eghbal_register_category_fields');

/**
 * اگر ACF نصب نیست، از متافیلدهای معمولی استفاده کن
 */
function eghbal_add_meta_boxes() {
    add_meta_box(
        'eghbal_category_settings',
        '⚙️ تنظیمات دسته‌بندی',
        'eghbal_category_meta_box_callback',
        'page',
        'normal',
        'high'
    );
}

// این فقط اگر ACF نصب نباشد فعال می‌شود
if (!function_exists('acf_add_local_field_group')) {
    add_action('add_meta_boxes', 'eghbal_add_meta_boxes');
}

/**
 * نمایش Meta Box ساده
 */
function eghbal_category_meta_box_callback($post) {
    wp_nonce_field('eghbal_category_meta', 'eghbal_category_nonce');
    
    $accent_color = get_post_meta($post->ID, '_category_accent_color', true);
    $icon = get_post_meta($post->ID, '_category_icon', true);
    
    ?>
    <div style="padding: 15px; background: #f0f0f1; border-radius: 4px;">
        <p>
            <label style="font-weight: 600; display: block; margin-bottom: 5px;">🎨 رنگ اختصاصی دسته:</label>
            <input type="color" name="category_accent_color" value="<?php echo esc_attr($accent_color ?: '#3b82f6'); ?>" style="width: 100px; height: 40px; border: none; cursor: pointer;">
        </p>
        <p>
            <label style="font-weight: 600; display: block; margin-bottom: 5px;">⚙️ آیکون دسته (ایموجی):</label>
            <input type="text" name="category_icon" value="<?php echo esc_attr($icon ?: '⚙️'); ?>" maxlength="5" style="font-size: 24px; width: 100px; text-align: center;">
        </p>
        <p class="description" style="background: #fff3cd; padding: 10px; border-left: 3px solid #ffc107; margin-top: 15px;">
            ⚠️ <strong>توجه:</strong> برای استفاده از تمام ویژگی‌ها (ویژگی‌ها، کاربردها، FAQ و...)، لطفاً پلاگین <strong>Advanced Custom Fields</strong> را نصب و فعال کنید.
        </p>
    </div>
    <?php
}

/**
 * ذخیره Meta Box
 */
function eghbal_save_category_meta($post_id) {
    // بررسی nonce
    if (!isset($_POST['eghbal_category_nonce']) || 
        !wp_verify_nonce($_POST['eghbal_category_nonce'], 'eghbal_category_meta')) {
        return;
    }
    
    // بررسی autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // بررسی دسترسی
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // ذخیره رنگ
    if (isset($_POST['category_accent_color'])) {
        $color = sanitize_hex_color($_POST['category_accent_color']);
        if ($color) {
            update_post_meta($post_id, '_category_accent_color', $color);
        }
    }
    
    // ذخیره آیکون
    if (isset($_POST['category_icon'])) {
        update_post_meta($post_id, '_category_icon', sanitize_text_field($_POST['category_icon']));
    }
}
add_action('save_post', 'eghbal_save_category_meta');
