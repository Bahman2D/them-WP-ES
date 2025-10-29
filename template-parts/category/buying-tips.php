<?php
/**
 * Template Part: Buying Tips
 * 
 * نکات مهم در خرید این دسته از فولاد
 * - توصیه‌های تخصصی
 * - نکات ایمنی و کیفیت
 * 
 * @package Eghbal_Steel
 */

// دریافت نکات از متافیلد
$buying_tips = get_post_meta(get_the_ID(), '_buying_tips', true);

// اگر نکته تعریف نشده، از پیش‌فرض استفاده کن
if (empty($buying_tips) || !is_array($buying_tips)) {
    $buying_tips = array(
        array(
            'title' => 'گواهینامه تست را حتماً دریافت کنید',
            'description' => 'گواهی آنالیز شیمیایی و تست متالوژی برای اطمینان از اصالت محصول ضروری است.'
        ),
        array(
            'title' => 'از تامین‌کنندگان معتبر خرید کنید',
            'description' => 'خرید از فروشندگان دارای سابقه و مجوزهای لازم خطر خرید کالای تقلبی را کاهش می‌دهد.'
        ),
        array(
            'title' => 'نوع عملیات حرارتی را مشخص کنید',
            'description' => 'خرید در حالت نرم (آنیل) برای ماشین‌کاری راحت‌تر است یا سخت‌شده برای استفاده مستقیم.'
        ),
        array(
            'title' => 'تلرانس‌ها را دقیق بررسی کنید',
            'description' => 'برای قطعات دقیق، تلرانس ابعادی بسیار مهم است و باید با استاندارد مطابقت داشته باشد.'
        ),
        array(
            'title' => 'مشاوره تخصصی بگیرید',
            'description' => 'قبل از خرید حتماً با کارشناسان ما مشورت کنید تا بهترین گزینه را انتخاب کنید.'
        ),
    );
}

if (empty($buying_tips)) {
    return;
}
?>

<section id="buying-tips-section" class="category-buying-tips-section">
    <div class="section-header">
        <h2 class="section-title">
            <span class="title-icon">✅</span>
            نکات مهم در خرید <?php echo get_the_title(); ?>
        </h2>
        <p class="section-description">
            پیش از خرید این نکات مهم را حتماً بخوانید
        </p>
    </div>

    <div class="buying-tips-list">
        <?php foreach ($buying_tips as $index => $tip) : 
            $title = isset($tip['title']) ? $tip['title'] : '';
            $description = isset($tip['description']) ? $tip['description'] : '';
            
            if (empty($title)) continue;
        ?>
            <div class="buying-tip-card" data-aos="fade-right" data-aos-delay="<?php echo $index * 100; ?>">
                <div class="tip-number">
                    <span><?php echo $index + 1; ?></span>
                </div>
                <div class="tip-content">
                    <h3 class="tip-title"><?php echo esc_html($title); ?></h3>
                    <p class="tip-description"><?php echo esc_html($description); ?></p>
                </div>
                <div class="tip-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- باکس تماس -->
    <div class="buying-tips-cta">
        <div class="cta-icon">💡</div>
        <div class="cta-content">
            <h3 class="cta-title">نیاز به مشاوره تخصصی دارید؟</h3>
            <p class="cta-description">
                تیم کارشناسان ما آماده پاسخگویی به سوالات شما و ارائه بهترین راهکار برای نیازهای شما هستند
            </p>
            <div class="cta-buttons">
                <a href="tel:02188888888" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    <span>تماس با ما</span>
                </a>
                <a href="#contact-form" class="btn btn-outline">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                        <polyline points="22,6 12,13 2,6"></polyline>
                    </svg>
                    <span>ارسال پیام</span>
                </a>
            </div>
        </div>
    </div>
</section>
