<?php
/**
 * Index Template
 * 
 * فایل پیش‌فرض - فالبک برای تمام صفحات
 * 
 * @package Eghbal_Steel
 * @version 1.0.0
 */

get_header(); ?>

<main class="site-main" id="main">
    <div class="container">
        
        <?php if (have_posts()) : ?>
            
            <div class="posts-grid">
                <?php while (have_posts()) : the_post(); ?>
                    
                    <article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
                        
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('blog-card'); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="post-content">
                            <h2 class="post-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h2>
                            
                            <div class="post-meta">
                                <span class="post-date">
                                    <?php echo get_the_date(); ?>
                                </span>
                            </div>
                            
                            <div class="post-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <a href="<?php the_permalink(); ?>" class="btn btn-primary">
                                ادامه مطلب
                            </a>
                        </div>
                        
                    </article>
                    
                <?php endwhile; ?>
            </div>
            
            <?php
            // Pagination
            the_posts_pagination(array(
                'mid_size' => 2,
                'prev_text' => __('قبلی', 'eghbal-steel'),
                'next_text' => __('بعدی', 'eghbal-steel'),
            ));
            ?>
            
        <?php else : ?>
            
            <div class="no-posts">
                <h2>هیچ محتوایی یافت نشد</h2>
                <p>متاسفانه محتوای مورد نظر شما یافت نشد.</p>
                <a href="<?php echo home_url('/'); ?>" class="btn btn-primary">
                    بازگشت به صفحه اصلی
                </a>
            </div>
            
        <?php endif; ?>
        
    </div>
</main>

<?php get_footer(); ?>
