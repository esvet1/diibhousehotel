<?php get_header(); ?>
<section class="shell section">
    <header class="section-heading"><h1><?php single_post_title(); ?></h1></header>
    <?php if (have_posts()) : ?>
        <div class="room-grid grid">
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('room-card'); ?>>
                <?php if (has_post_thumbnail()) : ?>
                    <a class="room-photo" href="<?php the_permalink(); ?>" aria-label="<?php the_title_attribute(); ?>"><?php the_post_thumbnail('large'); ?></a>
                <?php endif; ?>
                <div class="room-copy">
                    <h2 class="journal-card-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <?php the_excerpt(); ?>
                    <a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e('Yazıyı okuyun', 'diib-house'); ?> ↗</a>
                </div>
            </article>
        <?php endwhile; ?>
        </div>
        <?php the_posts_pagination(); ?>
    <?php else : ?>
        <p><?php esc_html_e('Henüz yazı eklenmedi.', 'diib-house'); ?></p>
    <?php endif; ?>
</section>
<?php get_footer(); ?>
