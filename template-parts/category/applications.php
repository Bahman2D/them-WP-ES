<?php
/**
 * Template Part: Applications
 * 
 * کاربردها و صنایع مرتبط با این دسته
 * - داده‌ها از متافیلدهای صفحه
 * - نمایش تصویری و جذاب
 * 
 * @package Eghbal_Steel
 */

// دریافت کاربردها از متافیلد
$applications = get_post_meta(get_the_ID(), '_category_applications', true);

// اگر کاربرد تعریف نشده، از پیش‌فرض استفاده کن
if (empty($applications) || !is_array($applications)) {
    // پیش‌فرض بر اساس نوع دسته
    $page_slug = get_post_field('post_name', get_the_ID());
    
    if ($page_slug === 'bearing-steel') {
        $applications = array(
            array('icon' => '⚙️', 'title' => 'یاتاقان‌های صنعتی', 'description' => 'ساخت بلبرینگ‌های صنعتی و اتومبیلی'),
            array('icon' => '🚗', 'title' => 'صنعت خودرو', 'description' => 'قطعات بلبرینگ خودروهای سواری و سنگین'),
            array('icon' => '✈️', 'title' => 'صنایع هوایی', 'description' => 'بلبرینگ‌های هواپیما و هلیکوپتر'),
            array('icon' => '🏭', 'title' => 'ماشین‌آلات صنعتی', 'description' => 'تجهیزات چرخشی و ماشین‌آلات سنگین'),
            array('icon' => '🔧', 'title' => 'ابزار دقیق', 'description' => 'قطعات دقیق و یاتاقان‌های کوچک'),
            array('icon' => '⚡', 'title' => 'صنایع برق', 'description' => 'موتورها و ژنراتورهای صنعتی'),
        );
    } else {
        $applications = array(
            array('icon' => '🏭', 'title' => 'صنایع مختلف', 'description' => 'کاربردهای متنوع صنعتی'),
            array('icon' => '🔧', 'title' => 'ماشین‌سازی', 'description' => 'ساخت قطعات مختلف'),
        );
    }
}

if (empty($applications)) {
    return;
}
?>

<section id="applications-section" class="category-applications-section">
    <div class="section-header">
        <h2 class="section-title">
            <span class="title-icon">🎯</span>
            کاربردها و صنایع مرتبط
        </h2>
        <p class="section-description">
            <?php echo get_the_title(); ?> در چه صنایعی کاربرد دارد؟
        </p>
    </div>

    <div class="applications-grid">
        <?php foreach ($applications as $application) : 
            $icon = isset($application['icon']) ? $application['icon'] : '🏭';
            $title = isset($application['title']) ? $application['title'] : '';
            $description = isset($application['description']) ? $application['description'] : '';
            
            if (empty($title)) continue;
        ?>
            <div class="application-card" data-aos="zoom-in">
                <div class="application-icon-wrapper">
                    <div class="application-icon"><?php echo $icon; ?></div>
                </div>
                <h3 class="application-title"><?php echo esc_html($title); ?></h3>
                <p class="application-description"><?php echo esc_html($description); ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- آمار کاربردها -->
    <div class="applications-stats">
        <div class="stat-box">
            <div class="stat-number"><?php echo count($applications); ?>+</div>
            <div class="stat-label">کاربرد صنعتی</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-box">
            <div class="stat-number">100+</div>
            <div class="stat-label">پروژه موفق</div>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-box">
            <div class="stat-number">24/7</div>
            <div class="stat-label">مشاوره تخصصی</div>
        </div>
    </div>
</section>
