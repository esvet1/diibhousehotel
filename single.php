<?php get_header(); ?>
<?php while (have_posts()) : the_post(); ?>
    <article class="shell section">
        <?php if (get_option('page_for_posts')) : ?>
            <a class="text-link" href="<?php echo esc_url(get_permalink((int) get_option('page_for_posts'))); ?>">← <?php esc_html_e('Şanlıurfa rehberi', 'diib-house'); ?></a>
        <?php endif; ?>
        <h1 class="page-title"><?php the_title(); ?></h1>
        <?php the_post_thumbnail('large', ['class' => 'page-photo']); ?>
        <div class="prose journal-content"><?php the_content(); wp_link_pages(); ?></div>
    </article>
<?php endwhile; ?>
<?php get_footer(); ?>
