<?php get_header(); ?>
<section class="shell section prose">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article>
                <?php if (is_singular()) : ?>
                    <h1><?php the_title(); ?></h1>
                    <?php the_content(); wp_link_pages(); ?>
                <?php else : ?>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <?php the_excerpt(); ?>
                <?php endif; ?>
            </article>
        <?php endwhile; ?>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <h1><?php esc_html_e('Sayfa bulunamadı', 'diib-house'); ?></h1>
        <a class="text-link" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Ana sayfaya dön', 'diib-house'); ?></a>
    <?php endif; ?>
</section>
<?php get_footer(); ?>
