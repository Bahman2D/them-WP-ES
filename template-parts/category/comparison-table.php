<?php
/**
 * Template Part: Comparison Table
 * 
 * جدول مقایسه آلیاژها
 * - داده‌ها از متافیلدهای صفحات child
 * - مقایسه ترکیب شیمیایی، خواص مکانیکی، کاربردها
 * - قابلیت انتخاب آلیاژهای مورد نظر برای مقایسه
 * 
 * @package Eghbal_Steel
 */

global $post;

// دریافت آلیاژها
$child_alloys = get_children(array(
    'post_parent' => get_the_ID(),
    'post_type' => 'page',
    'post_status' => 'publish',
    'orderby' => 'menu_order title',
    'order' => 'ASC',
    'numberposts' => -1
));

// اگر کمتر از 2 آلیاژ باشد، جدول مقایسه نشان نده
if (count($child_alloys) < 2) {
    return;
}

// محدود کردن به 4 آلیاژ اول برای نمایش اولیه
$display_alloys = array_slice($child_alloys, 0, 4);
?>

<section id="comparison-section" class="category-comparison-section">
    <div class="section-header">
        <h2 class="section-title">
            <span class="title-icon">⚖️</span>
            مقایسه آلیاژها
        </h2>
        <p class="section-description">
            مقایسه سریع مشخصات فنی و ترکیب شیمیایی آلیاژهای مختلف
        </p>
    </div>

    <!-- انتخابگر آلیاژها برای مقایسه -->
    <div class="comparison-selector">
        <div class="selector-label">آلیاژهای مورد نظر برای مقایسه را انتخاب کنید:</div>
        <div class="selector-checkboxes">
            <?php foreach ($child_alloys as $index => $alloy) : ?>
                <label class="checkbox-label">
                    <input 
                        type="checkbox" 
                        class="comparison-checkbox" 
                        data-alloy-id="<?php echo $alloy->ID; ?>"
                        <?php echo ($index < 4) ? 'checked' : ''; ?>
                    >
                    <span><?php echo esc_html($alloy->post_title); ?></span>
                </label>
            <?php endforeach; ?>
        </div>
        <div class="selector-note">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="16" x2="12" y2="12"></line>
                <line x1="12" y1="8" x2="12.01" y2="8"></line>
            </svg>
            <span>حداکثر 4 آلیاژ را می‌توانید با هم مقایسه کنید</span>
        </div>
    </div>

    <!-- جدول مقایسه -->
    <div class="comparison-table-wrapper">
        <table class="comparison-table" id="comparisonTable">
            <thead>
                <tr>
                    <th class="property-column">ویژگی</th>
                    <?php foreach ($display_alloys as $alloy) : ?>
                        <th class="alloy-column" data-alloy-id="<?php echo $alloy->ID; ?>">
                            <div class="alloy-header">
                                <div class="alloy-name"><?php echo esc_html($alloy->post_title); ?></div>
                                <a href="<?php echo get_permalink($alloy->ID); ?>" class="alloy-link" target="_blank">
                                    مشاهده جزئیات →
                                </a>
                            </div>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            
            <tbody>
                <!-- اطلاعات عمومی -->
                <tr class="section-header-row">
                    <td colspan="<?php echo count($display_alloys) + 1; ?>">
                        <strong>اطلاعات عمومی</strong>
                    </td>
                </tr>
                
                <tr>
                    <td class="property-name">نام استاندارد DIN</td>
                    <?php foreach ($display_alloys as $alloy) : 
                        $din = get_post_meta($alloy->ID, '_din_number', true);
                    ?>
                        <td><?php echo $din ?: '—'; ?></td>
                    <?php endforeach; ?>
                </tr>
                
                <tr>
                    <td class="property-name">شماره ماده</td>
                    <?php foreach ($display_alloys as $alloy) : 
                        $material_number = get_post_meta($alloy->ID, '_material_number', true);
                    ?>
                        <td><?php echo $material_number ?: '—'; ?></td>
                    <?php endforeach; ?>
                </tr>
                
                <tr>
                    <td class="property-name">نام رایج</td>
                    <?php foreach ($display_alloys as $alloy) : 
                        $common_name = get_post_meta($alloy->ID, '_common_name', true);
                    ?>
                        <td><?php echo $common_name ?: '—'; ?></td>
                    <?php endforeach; ?>
                </tr>

                <!-- ترکیب شیمیایی -->
                <tr class="section-header-row">
                    <td colspan="<?php echo count($display_alloys) + 1; ?>">
                        <strong>ترکیب شیمیایی (%)</strong>
                    </td>
                </tr>
                
                <?php
                // عناصر شیمیایی برای مقایسه
                $chemical_elements = array(
                    '_chemical_carbon' => 'کربن (C)',
                    '_chemical_chromium' => 'کروم (Cr)',
                    '_chemical_manganese' => 'منگنز (Mn)',
                    '_chemical_silicon' => 'سیلیسیوم (Si)',
                    '_chemical_nickel' => 'نیکل (Ni)',
                    '_chemical_molybdenum' => 'مولیبدن (Mo)',
                    '_chemical_phosphorus' => 'فسفر (P)',
                    '_chemical_sulfur' => 'گوگرد (S)',
                );
                
                foreach ($chemical_elements as $meta_key => $label) :
                    // بررسی اینکه حداقل یکی از آلیاژها این عنصر را داشته باشد
                    $has_value = false;
                    foreach ($display_alloys as $alloy) {
                        if (get_post_meta($alloy->ID, $meta_key, true)) {
                            $has_value = true;
                            break;
                        }
                    }
                    
                    if (!$has_value) continue;
                ?>
                    <tr>
                        <td class="property-name"><?php echo $label; ?></td>
                        <?php foreach ($display_alloys as $alloy) : 
                            $value = get_post_meta($alloy->ID, $meta_key, true);
                        ?>
                            <td class="numeric-value"><?php echo $value ?: '—'; ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>

                <!-- خواص مکانیکی -->
                <tr class="section-header-row">
                    <td colspan="<?php echo count($display_alloys) + 1; ?>">
                        <strong>خواص مکانیکی</strong>
                    </td>
                </tr>
                
                <?php
                $mechanical_properties = array(
                    '_mechanical_tensile_strength' => 'استحکام کششی (MPa)',
                    '_mechanical_yield_strength' => 'تنش تسلیم (MPa)',
                    '_mechanical_hardness' => 'سختی (HRC)',
                    '_mechanical_elongation' => 'ازدیاد طول (%)',
                );
                
                foreach ($mechanical_properties as $meta_key => $label) :
                    $has_value = false;
                    foreach ($display_alloys as $alloy) {
                        if (get_post_meta($alloy->ID, $meta_key, true)) {
                            $has_value = true;
                            break;
                        }
                    }
                    
                    if (!$has_value) continue;
                ?>
                    <tr>
                        <td class="property-name"><?php echo $label; ?></td>
                        <?php foreach ($display_alloys as $alloy) : 
                            $value = get_post_meta($alloy->ID, $meta_key, true);
                        ?>
                            <td class="numeric-value"><?php echo $value ?: '—'; ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>

                <!-- کاربردهای اصلی -->
                <tr class="section-header-row">
                    <td colspan="<?php echo count($display_alloys) + 1; ?>">
                        <strong>کاربردهای اصلی</strong>
                    </td>
                </tr>
                
                <tr>
                    <td class="property-name">کاربردها</td>
                    <?php foreach ($display_alloys as $alloy) : 
                        $applications = get_post_meta($alloy->ID, '_applications', true);
                        if (is_array($applications)) {
                            $apps_text = implode('، ', array_slice($applications, 0, 3));
                        } else {
                            $apps_text = $applications;
                        }
                    ?>
                        <td class="applications-cell">
                            <?php echo $apps_text ?: '—'; ?>
                            <?php if (is_array($applications) && count($applications) > 3) : ?>
                                <span class="more-indicator">و <?php echo count($applications) - 3; ?> مورد دیگر</span>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>

                <!-- معادل‌های بین‌المللی -->
                <tr class="section-header-row">
                    <td colspan="<?php echo count($display_alloys) + 1; ?>">
                        <strong>معادل‌های بین‌المللی</strong>
                    </td>
                </tr>
                
                <?php
                $equivalents = array(
                    '_equivalent_aisi' => 'AISI',
                    '_equivalent_jis' => 'JIS',
                    '_equivalent_bs' => 'BS',
                    '_equivalent_astm' => 'ASTM',
                );
                
                foreach ($equivalents as $meta_key => $label) :
                    $has_value = false;
                    foreach ($display_alloys as $alloy) {
                        if (get_post_meta($alloy->ID, $meta_key, true)) {
                            $has_value = true;
                            break;
                        }
                    }
                    
                    if (!$has_value) continue;
                ?>
                    <tr>
                        <td class="property-name"><?php echo $label; ?></td>
                        <?php foreach ($display_alloys as $alloy) : 
                            $value = get_post_meta($alloy->ID, $meta_key, true);
                        ?>
                            <td><?php echo $value ?: '—'; ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>

            </tbody>
        </table>
    </div>

    <!-- دکمه‌های عملیاتی -->
    <div class="comparison-actions">
        <button class="btn btn-outline" id="printComparisonBtn">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                <rect x="6" y="14" width="12" height="8"></rect>
            </svg>
            <span>چاپ جدول</span>
        </button>
        
        <button class="btn btn-outline" id="exportComparisonBtn">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="7 10 12 15 17 10"></polyline>
                <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            <span>دانلود PDF</span>
        </button>
    </div>

</section>

<style>
/* استایل‌های ساده inline برای جدول مقایسه */
.comparison-table-wrapper {
    overflow-x: auto;
    margin: 2rem 0;
}

.comparison-table {
    width: 100%;
    border-collapse: collapse;
    background: var(--bg-primary);
    border-radius: var(--radius-lg);
    overflow: hidden;
}

.comparison-table th,
.comparison-table td {
    padding: 1rem;
    text-align: right;
    border: 1px solid var(--border-light);
}

.comparison-table th {
    background: var(--category-accent);
    color: white;
    font-weight: bold;
}

.comparison-table .section-header-row td {
    background: var(--bg-secondary);
    font-weight: bold;
    padding: 0.75rem 1rem;
}

.comparison-table .property-name {
    font-weight: 500;
    background: var(--bg-secondary);
}

.comparison-table .numeric-value {
    font-family: monospace;
    text-align: center;
}

.comparison-selector {
    background: var(--bg-secondary);
    padding: 1.5rem;
    border-radius: var(--radius-lg);
    margin-bottom: 1.5rem;
}

.selector-checkboxes {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    margin: 1rem 0;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
}
</style>
