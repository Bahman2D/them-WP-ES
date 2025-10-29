<?php
/**
 * Template Part: Features
 * 
 * ویژگی‌های برجسته این دسته از فولاد
 * - داده‌ها از متافیلدهای صفحه
 * - قابلیت افزودن ویژگی‌های متنوع
 * 
 * @package Eghbal_Steel
 */

// دریافت ویژگی‌ها از متافیلدها
$features = get_post_meta(get_the_ID(), '_category_features', true);

// اگر ویژگی تعریف نشده، از پیش‌فرض استفاده کن
if (empty($features) || !is_array($features)) {
    $features = array(
        array(
            'icon' => '💎',
            'title' => 'کیفیت برتر',
            'description' => 'تولید با استانداردهای جهانی و کنترل کیفیت دقیق'
        ),
        array(
            'icon' => '🔬',
            'title' => 'تست شده',
            'description' => 'آزمایش و تست در آزمایشگاه‌های معتبر داخلی و خارجی'
        ),
        array(
            'icon' => '📜',
            'title' => 'گواهینامه معتبر',
            'description' => 'دارای گواهی تست و آنالیز شیمیایی اصل'
        ),
        array(
            'icon' => '🚚',
            'title' => 'ارسال سریع',
            'description' => 'تحویل سریع به سراسر ایران با بسته‌بندی استاندارد'
        ),
    );
}

if (empty($features)) {
    return;
}
?>

<section id="features-section" class="category-features-section">
    <div class="section-header">
        <h2 class="section-title">
            <span class="title-icon">✨</span>
            ویژگی‌های برجسته
        </h2>
        <p class="section-description">
            چرا خرید <?php echo get_the_title(); ?> از فولاد اقبالی؟
        </p>
    </div>

    <div class="features-grid">
        <?php foreach ($features as $feature) : 
            $icon = isset($feature['icon']) ? $feature['icon'] : '⭐';
            $title = isset($feature['title']) ? $feature['title'] : '';
            $description = isset($feature['description']) ? $feature['description'] : '';
            
            if (empty($title)) continue;
        ?>
            <div class="feature-card" data-aos="fade-up">
                <div class="feature-icon"><?php echo $icon; ?></div>
                <h3 class="feature-title"><?php echo esc_html($title); ?></h3>
                <p class="feature-description"><?php echo esc_html($description); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>
