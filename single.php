<?php get_header(); ?>
<?php while (have_posts()) : the_post(); ?>
    <article class="shell section">
        <?php if (get_option('page_for_posts')) : ?>
            <a class="text-link" href="<?php echo esc_url(get_permalink((int) get_option('page_for_posts'))); ?>">← <?php esc_html_e('Şanlıurfa rehberi', 'diib-house'); ?></a>
        <?php endif; ?>
        <h1 class="page-title"><?php the_title(); ?></h1>
        <p class="post-meta"><?php esc_html_e('Diib House ekibi', 'diib-house'); ?> · <?php esc_html_e('Güncellendi:', 'diib-house'); ?> <time datetime="<?php echo esc_attr(get_the_modified_date('c')); ?>"><?php echo esc_html(get_the_modified_date()); ?></time></p>
        <?php the_post_thumbnail('large', ['class' => 'page-photo']); ?>
        <div class="prose journal-content"><?php the_content(); wp_link_pages(); ?></div>
        <p class="post-disclosure"><?php esc_html_e('Bu rehberi, Balıklıgöl yakınındaki Diib House otelini işleten ekibimiz hazırladı. Otel önerilerimiz bağımsız bir değerlendirme değildir; fiyat, saat ve ulaşım bilgilerini gitmeden önce resmi kaynaklardan teyit etmenizi öneririz.', 'diib-house'); ?></p>
    </article>
<?php endwhile; ?>
<?php get_footer(); ?>
