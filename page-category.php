<?php
/**
 * Template Name: صفحه دسته‌بندی فولاد
 * 
 * تمپلیت صفحه دسته‌بندی - برای صفحات مثل فولاد بلبرینگ، فنر، نیتراته و...
 * 
 * ویژگی‌ها:
 * - محتوای اصلی از گوتنبرگ (Gutenberg Content)
 * - لیست آلیاژها از صفحات child (Child Pages)
 * - اطلاعات مقایسه از متافیلدهای آلیاژ (Meta Fields)
 * - رنگ‌بندی خودکار بر اساس دسته
 * - کاملاً داینامیک و قابل استفاده مجدد
 * 
 * @package Eghbal_Steel
 * @version 1.0.0
 */

get_header();

// دریافت اطلاعات صفحه جاری
global $post;
$page_slug = $post->post_name;
$page_title = get_the_title();
$page_excerpt = get_the_excerpt();

// دریافت رنگ اختصاصی دسته از متافیلد یا تابع helper
$category_color = get_post_meta(get_the_ID(), '_category_accent_color', true);
if (empty($category_color)) {
    $category_color = eghbal_get_category_color($page_slug);
}

// دریافت آلیاژهای این دسته (صفحات child)
$child_alloys = get_children(array(
    'post_parent' => get_the_ID(),
    'post_type' => 'page',
    'post_status' => 'publish',
    'orderby' => 'menu_order title',
    'order' => 'ASC',
    'numberposts' => -1
));

// آیکون دسته
$category_icon = get_post_meta(get_the_ID(), '_category_icon', true) ?: '⚙️';

// آمار دسته
$alloys_count = count($child_alloys);
$applications_count = get_post_meta(get_the_ID(), '_applications_count', true) ?: '10+';
$industries_count = get_post_meta(get_the_ID(), '_industries_count', true) ?: '15+';

?>

<!-- تنظیم رنگ دسته به صورت inline برای استفاده در CSS -->
<style>
    :root {
        --category-accent: <?php echo esc_attr($category_color); ?>;
        --category-accent-light: <?php echo esc_attr($category_color); ?>20;
        --category-accent-dark: <?php echo esc_attr($category_color); ?>dd;
    }
</style>

<!-- Main Container -->
<main class="category-page" data-category="<?php echo esc_attr($page_slug); ?>">

    <!-- Hero Section -->
    <?php get_template_part('template-parts/category/hero'); ?>

    <!-- Breadcrumb -->
    <?php get_template_part('template-parts/global/breadcrumbs'); ?>

    <div class="category-content-wrapper">
        <div class="container">
            <div class="category-grid">
                
                <!-- محتوای اصلی -->
                <div class="category-main-content">
                    
                    <!-- معرفی دسته (محتوای گوتنبرگ) -->
                    <section class="category-intro-section">
                        <?php
                        // محتوای بلوک‌های گوتنبرگ
                        if (have_posts()) :
                            while (have_posts()) : the_post();
                                the_content();
                            endwhile;
                        endif;
                        ?>
                    </section>

                    <!-- لیست آلیاژها -->
                    <?php 
                    if (!empty($child_alloys)) {
                        get_template_part('template-parts/category/alloys-grid'); 
                    }
                    ?>

                    <!-- جدول مقایسه آلیاژها -->
                    <?php 
                    if (!empty($child_alloys) && count($child_alloys) > 1) {
                        get_template_part('template-parts/category/comparison-table'); 
                    }
                    ?>

                    <!-- ویژگی‌های دسته -->
                    <?php get_template_part('template-parts/category/features'); ?>

                    <!-- کاربردها و صنایع -->
                    <?php get_template_part('template-parts/category/applications'); ?>

                    <!-- نکات خرید -->
                    <?php get_template_part('template-parts/category/buying-tips'); ?>

                    <!-- سوالات متداول -->
                    <?php get_template_part('template-parts/category/faq'); ?>

                    <!-- نظرات کاربران -->
                    <?php if (comments_open() || get_comments_number()) : ?>
                        <section class="category-comments-section">
                            <?php comments_template(); ?>
                        </section>
                    <?php endif; ?>

                </div>

                <!-- Sidebar (Table of Contents) -->
                <aside class="category-sidebar desktop-toc">
                    <?php get_template_part('template-parts/category/table-of-contents'); ?>
                    
                    <!-- Quick Stats -->
                    <div class="category-stats-widget">
                        <h3 class="widget-title">آمار این دسته</h3>
                        <div class="stats-list">
                            <div class="stat-item">
                                <div class="stat-icon"><?php echo $category_icon; ?></div>
                                <div class="stat-content">
                                    <div class="stat-value"><?php echo $alloys_count; ?></div>
                                    <div class="stat-label">آلیاژ موجود</div>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-icon">🎯</div>
                                <div class="stat-content">
                                    <div class="stat-value"><?php echo $applications_count; ?></div>
                                    <div class="stat-label">کاربرد صنعتی</div>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-icon">🏭</div>
                                <div class="stat-content">
                                    <div class="stat-value"><?php echo $industries_count; ?></div>
                                    <div class="stat-label">صنعت هدف</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CTA سایدبار -->
                    <?php get_template_part('template-parts/category/sidebar-cta'); ?>
                </aside>

            </div>
        </div>
    </div>

    <!-- Footer CTA -->
    <?php get_template_part('template-parts/category/footer-cta'); ?>

</main>

<?php get_footer(); ?>
