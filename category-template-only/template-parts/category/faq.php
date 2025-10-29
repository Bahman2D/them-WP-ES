<?php
/**
 * Template Part: FAQ
 * 
 * سوالات متداول درباره این دسته
 * - داده‌ها از متافیلدهای صفحه
 * - Schema markup برای SEO
 * 
 * @package Eghbal_Steel
 */

// دریافت سوالات از متافیلد
$faq_items = get_post_meta(get_the_ID(), '_faq_items', true);

// اگر سوال تعریف نشده، از پیش‌فرض استفاده کن
if (empty($faq_items) || !is_array($faq_items)) {
    $page_slug = get_post_field('post_name', get_the_ID());
    
    if ($page_slug === 'bearing-steel') {
        $faq_items = array(
            array(
                'question' => 'تفاوت 100Cr6 با SAE 52100 چیست؟',
                'answer' => 'این دو یک فولاد هستند؛ 100Cr6 نام اروپایی (DIN) و SAE 52100 نام آمریکایی آن است.'
            ),
            array(
                'question' => 'چه دمایی برای سخت‌کاری فولاد بلبرینگ مناسب است؟',
                'answer' => 'معمولاً بین 820 تا 860 درجه سانتی‌گراد و سپس خنک‌کاری سریع در روغن.'
            ),
            array(
                'question' => 'آیا فولاد بلبرینگ در برابر زنگ مقاوم است؟',
                'answer' => 'فولاد بلبرینگ معمولی زنگ‌نزن نیست. برای محیط‌های خورنده باید از گریدهای استیل استفاده شود.'
            ),
            array(
                'question' => 'حداقل مقدار سفارش چقدر است؟',
                'answer' => 'بسته به نوع و ابعاد محصول متفاوت است. برای اطلاع دقیق با ما تماس بگیرید.'
            ),
        );
    } else {
        $faq_items = array(
            array(
                'question' => 'این نوع فولاد چه کاربردهایی دارد؟',
                'answer' => 'کاربردهای متنوعی در صنایع مختلف دارد. برای اطلاعات دقیق‌تر با ما تماس بگیرید.'
            ),
            array(
                'question' => 'حداقل مقدار سفارش چقدر است؟',
                'answer' => 'بسته به نوع و ابعاد محصول متفاوت است. لطفاً با تیم فروش تماس بگیرید.'
            ),
        );
    }
}

if (empty($faq_items)) {
    return;
}

// تولید JSON-LD Schema برای FAQ
$faq_schema = array(
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array()
);

foreach ($faq_items as $item) {
    $faq_schema['mainEntity'][] = array(
        '@type' => 'Question',
        'name' => $item['question'],
        'acceptedAnswer' => array(
            '@type' => 'Answer',
            'text' => $item['answer']
        )
    );
}
?>

<!-- FAQ Schema -->
<script type="application/ld+json">
<?php echo json_encode($faq_schema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>
</script>

<section id="faq-section" class="category-faq-section">
    <div class="section-header">
        <h2 class="section-title">
            <span class="title-icon">❓</span>
            سوالات متداول
        </h2>
        <p class="section-description">
            پاسخ سوالات رایج درباره <?php echo get_the_title(); ?>
        </p>
    </div>

    <div class="faq-accordion">
        <?php foreach ($faq_items as $index => $item) : 
            $question = isset($item['question']) ? $item['question'] : '';
            $answer = isset($item['answer']) ? $item['answer'] : '';
            
            if (empty($question) || empty($answer)) continue;
            
            $accordion_id = 'faq-' . $index;
        ?>
            <div class="faq-item" data-aos="fade-up" data-aos-delay="<?php echo $index * 50; ?>">
                <button 
                    class="faq-question" 
                    type="button"
                    aria-expanded="false"
                    aria-controls="<?php echo $accordion_id; ?>"
                    onclick="this.setAttribute('aria-expanded', this.getAttribute('aria-expanded') === 'false' ? 'true' : 'false'); this.parentElement.classList.toggle('active');"
                >
                    <span class="faq-question-text"><?php echo esc_html($question); ?></span>
                    <span class="faq-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </span>
                </button>
                
                <div class="faq-answer" id="<?php echo $accordion_id; ?>">
                    <div class="faq-answer-content">
                        <?php echo wp_kses_post(wpautop($answer)); ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- سوال دیگری دارید؟ -->
    <div class="faq-footer">
        <div class="faq-footer-content">
            <div class="faq-footer-icon">🤔</div>
            <div class="faq-footer-text">
                <h3 class="faq-footer-title">سوال دیگری دارید؟</h3>
                <p class="faq-footer-description">
                    تیم پشتیبانی ما آماده پاسخگویی به سوالات شما است
                </p>
            </div>
            <a href="#contact-form" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                <span>ارسال سوال</span>
            </a>
        </div>
    </div>
</section>

<style>
/* استایل‌های Accordion */
.faq-item {
    background: var(--bg-primary);
    border: 1px solid var(--border-light);
    border-radius: var(--radius-lg);
    margin-bottom: 1rem;
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-item:hover {
    border-color: var(--category-accent);
}

.faq-question {
    width: 100%;
    padding: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 1.1rem;
    font-weight: 600;
    text-align: right;
    color: var(--text-primary);
    transition: all 0.3s ease;
}

.faq-question:hover {
    color: var(--category-accent);
}

.faq-icon {
    flex-shrink: 0;
    margin-right: 1rem;
    transition: transform 0.3s ease;
}

.faq-item.active .faq-icon {
    transform: rotate(180deg);
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease;
}

.faq-item.active .faq-answer {
    max-height: 500px;
}

.faq-answer-content {
    padding: 0 1.5rem 1.5rem;
    color: var(--text-secondary);
    line-height: 1.8;
}
</style>
