<?php get_header(); ?>
<section class="hero">
    <?php echo diib_hero_image(); ?>
    <div class="shell hero-inner" data-intro>
        <p class="hero-place"><?php esc_html_e('Eyyübiye, Şanlıurfa', 'diib-house'); ?></p>
        <h1><?php echo esc_html(diib_hero_title()); ?></h1>
        <p class="hero-copy"><?php echo esc_html(diib_hero_text()); ?></p>
    </div>
</section>
<section class="shell rooms-section" aria-labelledby="room-heading">
    <div class="section-heading">
        <h2 id="room-heading"><?php esc_html_e('Odalar ve fiyatlar', 'diib-house'); ?></h2>
        <a class="text-link" href="<?php echo esc_url(diib_rooms_url()); ?>"><?php esc_html_e('Oda sayfaları', 'diib-house'); ?></a>
    </div>
    <?php get_template_part('room-list'); ?>
</section>
<section class="story">
    <div class="shell story-inner">
        <?php
        $diib_house = get_page_by_path('konak');
        echo $diib_house && has_post_thumbnail($diib_house) ? get_the_post_thumbnail($diib_house, 'large', ['loading' => 'lazy']) : '<img loading="lazy" src="' . esc_url(diib_asset('courtyard-900.jpg')) . '" alt="' . esc_attr__('Diib House taş avlusu', 'diib-house') . '">';
        ?>
        <div>
            <h2><?php esc_html_e('Balıklıgöl’e beş dakika', 'diib-house'); ?></h2>
            <p><?php esc_html_e('Güne taş avluda başlayın. Balıklıgöl’e, tarihi çarşılara ve Şanlıurfa’nın lezzet duraklarına yürüyerek ulaşın.', 'diib-house'); ?></p>
            <a class="text-link" href="<?php echo esc_url(diib_page_url('konak')); ?>"><?php esc_html_e('Konağı tanıyın', 'diib-house'); ?></a>
        </div>
    </div>
</section>
<?php
$diib_posts = new WP_Query(['post_type' => 'post', 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true]);
if ($diib_posts->have_posts()) :
?>
<section class="shell guide-section" aria-labelledby="guide-heading">
    <div class="section-heading">
        <h2 id="guide-heading"><?php esc_html_e('Şanlıurfa rehberi', 'diib-house'); ?></h2>
        <?php if (diib_guide_url()) : ?><a class="text-link" href="<?php echo esc_url(diib_guide_url()); ?>"><?php esc_html_e('Tüm yazılar', 'diib-house'); ?></a><?php endif; ?>
    </div>
    <ul class="guide-list">
        <?php while ($diib_posts->have_posts()) : $diib_posts->the_post(); ?>
            <li><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium', ['loading' => 'lazy', 'alt' => '']); ?><span><?php the_title(); ?></span></a></li>
        <?php endwhile; wp_reset_postdata(); ?>
    </ul>
</section>
<?php endif; ?>
<?php get_footer(); ?>
