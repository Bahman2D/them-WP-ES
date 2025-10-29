<?php
/**
 * Template Part: Alloys Grid
 * 
 * لیست آلیاژهای موجود در این دسته
 * - داده‌ها از صفحات child می‌آید
 * - اطلاعات هر آلیاژ از متافیلدها
 * - قابلیت فیلتر و مرتب‌سازی
 * 
 * @package Eghbal_Steel
 */

global $post;

// دریافت صفحات child (آلیاژها)
$child_alloys = get_children(array(
    'post_parent' => get_the_ID(),
    'post_type' => 'page',
    'post_status' => 'publish',
    'orderby' => 'menu_order title',
    'order' => 'ASC',
    'numberposts' => -1
));

if (empty($child_alloys)) {
    return;
}
?>

<section id="alloys-section" class="category-alloys-section">
    <div class="section-header">
        <h2 class="section-title">
            <span class="title-icon">🔧</span>
            آلیاژهای موجود در این دسته
        </h2>
        <p class="section-description">
            انتخاب آلیاژ مناسب برای پروژه خود را از بین گزینه‌های زیر انجام دهید
        </p>
    </div>

    <!-- فیلترها و مرتب‌سازی -->
    <div class="alloys-filters">
        <div class="filter-group">
            <label class="filter-label">مرتب‌سازی:</label>
            <select class="filter-select" id="alloySortSelect">
                <option value="default">پیش‌فرض</option>
                <option value="name-asc">نام (الف-ی)</option>
                <option value="name-desc">نام (ی-الف)</option>
                <option value="popular">محبوب‌ترین</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label class="filter-label">نمایش:</label>
            <div class="view-toggle">
                <button class="view-btn active" data-view="grid" title="نمایش شبکه‌ای">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                </button>
                <button class="view-btn" data-view="list" title="نمایش لیستی">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="8" y1="6" x2="21" y2="6"></line>
                        <line x1="8" y1="12" x2="21" y2="12"></line>
                        <line x1="8" y1="18" x2="21" y2="18"></line>
                        <line x1="3" y1="6" x2="3.01" y2="6"></line>
                        <line x1="3" y1="12" x2="3.01" y2="12"></line>
                        <line x1="3" y1="18" x2="3.01" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Grid آلیاژها -->
    <div class="alloys-grid" id="alloysGrid">
        <?php foreach ($child_alloys as $alloy) : 
            // دریافت متافیلدهای آلیاژ
            $alloy_id = $alloy->ID;
            $alloy_title = $alloy->post_title;
            $alloy_url = get_permalink($alloy_id);
            $alloy_excerpt = wp_trim_words(get_the_excerpt($alloy_id), 15);
            
            // متافیلدهای سفارشی
            $din_number = get_post_meta($alloy_id, '_din_number', true);
            $material_number = get_post_meta($alloy_id, '_material_number', true);
            $common_name = get_post_meta($alloy_id, '_common_name', true);
            $popular = get_post_meta($alloy_id, '_is_popular', true);
            
            // ترکیب شیمیایی اصلی
            $carbon = get_post_meta($alloy_id, '_chemical_carbon', true);
            $chromium = get_post_meta($alloy_id, '_chemical_chromium', true);
            
            // کاربردها
            $applications = get_post_meta($alloy_id, '_applications', true);
            if (is_array($applications)) {
                $main_application = !empty($applications) ? $applications[0] : 'صنایع مختلف';
            } else {
                $main_application = $applications ?: 'صنایع مختلف';
            }
            
            // وضعیت موجودی
            $stock_status = get_post_meta($alloy_id, '_stock_status', true) ?: 'in-stock';
            ?>
            
            <div class="alloy-card" data-alloy-name="<?php echo esc_attr($alloy_title); ?>" data-popular="<?php echo $popular ? '1' : '0'; ?>">
                
                <!-- بج محبوبیت -->
                <?php if ($popular) : ?>
                    <div class="alloy-badge popular">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                        </svg>
                        <span>محبوب</span>
                    </div>
                <?php endif; ?>
                
                <!-- محتوای کارت -->
                <div class="alloy-card-content">
                    
                    <!-- هدر کارت -->
                    <div class="alloy-card-header">
                        <h3 class="alloy-card-title">
                            <a href="<?php echo esc_url($alloy_url); ?>">
                                <?php echo esc_html($alloy_title); ?>
                            </a>
                        </h3>
                        
                        <?php if ($common_name) : ?>
                            <div class="alloy-card-subtitle">
                                <?php echo esc_html($common_name); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- مشخصات سریع -->
                    <div class="alloy-card-specs">
                        <?php if ($din_number) : ?>
                            <div class="spec-item">
                                <span class="spec-label">DIN:</span>
                                <span class="spec-value"><?php echo esc_html($din_number); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($material_number) : ?>
                            <div class="spec-item">
                                <span class="spec-label">شماره ماده:</span>
                                <span class="spec-value"><?php echo esc_html($material_number); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($carbon) : ?>
                            <div class="spec-item">
                                <span class="spec-label">کربن:</span>
                                <span class="spec-value"><?php echo esc_html($carbon); ?>%</span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($chromium) : ?>
                            <div class="spec-item">
                                <span class="spec-label">کروم:</span>
                                <span class="spec-value"><?php echo esc_html($chromium); ?>%</span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- کاربرد اصلی -->
                    <div class="alloy-card-application">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>
                        <span><?php echo esc_html($main_application); ?></span>
                    </div>

                    <!-- توضیحات کوتاه -->
                    <?php if ($alloy_excerpt) : ?>
                        <p class="alloy-card-excerpt">
                            <?php echo esc_html($alloy_excerpt); ?>
                        </p>
                    <?php endif; ?>

                </div>

                <!-- فوتر کارت -->
                <div class="alloy-card-footer">
                    
                    <!-- وضعیت موجودی -->
                    <div class="stock-status <?php echo esc_attr($stock_status); ?>">
                        <?php if ($stock_status === 'in-stock') : ?>
                            <span class="status-indicator"></span>
                            <span>موجود در انبار</span>
                        <?php elseif ($stock_status === 'on-order') : ?>
                            <span class="status-indicator"></span>
                            <span>موجود به زودی</span>
                        <?php else : ?>
                            <span class="status-indicator"></span>
                            <span>سفارشی</span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- دکمه‌ها -->
                    <div class="alloy-card-actions">
                        <a href="<?php echo esc_url($alloy_url); ?>" class="btn btn-sm btn-primary">
                            مشاهده جزئیات
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                <polyline points="12 5 19 12 12 19"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>

            </div>

        <?php endforeach; ?>
    </div>

    <!-- پیام خالی -->
    <div class="alloys-empty" id="alloysEmpty" style="display: none;">
        <div class="empty-icon">🔍</div>
        <div class="empty-title">آلیاژی یافت نشد</div>
        <div class="empty-description">لطفاً فیلترهای دیگری را امتحان کنید</div>
    </div>

</section>
