<?php get_header(); ?>
<section class="hero" aria-labelledby="hero-heading">
    <picture class="hero-media">
        <source type="image/webp" srcset="<?php echo esc_url(diib_asset('hero-konak.webp')); ?>">
        <img src="<?php echo esc_url(diib_asset('hero-konak.jpg')); ?>" alt="<?php esc_attr_e('Diib House’un taş avlusu ve merdivenleri, yıldızlı bir gecede', 'diib-house'); ?>" width="704" height="1068" fetchpriority="high" decoding="async">
    </picture>
    <div class="hero-inner shell" data-intro>
        <img class="hero-mark" src="<?php echo esc_url(diib_asset('logo-mark.webp')); ?>" srcset="<?php echo esc_url(diib_asset('logo-mark.webp')); ?> 160w, <?php echo esc_url(diib_asset('logo-mark@2x.webp')); ?> 320w" sizes="68px" alt="" width="160" height="98" decoding="async">
        <p class="intro-place"><?php esc_html_e('Eyyübiye, Şanlıurfa · Butik otel', 'diib-house'); ?></p>
        <h1 id="hero-heading"><?php echo esc_html(diib_hero_title()); ?></h1>
        <p class="hero-lede"><?php esc_html_e('Urfa’nın kalbinde, tarihin içinde: Balıklıgöl’e yürüme mesafesinde, 175 yıllık konakta 11 oda.', 'diib-house'); ?></p>
        <div class="hero-actions">
            <a class="button hero-go" href="#odalar"><?php esc_html_e('Odaları ve fiyatları gör', 'diib-house'); ?></a>
            <?php diib_booking_link(esc_html__('Rezervasyon talebi', 'diib-house'), 'button button-ghost'); ?>
        </div>
    </div>
</section>
<section class="intro shell" id="odalar" aria-labelledby="room-heading">
    <h2 id="room-heading" class="rooms-title"><?php esc_html_e('Odalar', 'diib-house'); ?></h2>
    <?php get_template_part('room-list', null, ['layout' => 'carousel', 'eager' => false]); ?>
</section>
<?php if (function_exists('diib_reviews_section')) { diib_reviews_section('shell'); } ?>
<section class="story">
    <div class="shell story-inner">
        <?php
        $diib_story = (int) get_theme_mod('diib_hero_image');
        $diib_house = get_page_by_path('konak');
        if ($diib_story && wp_attachment_is_image($diib_story)) {
            echo wp_get_attachment_image($diib_story, 'large', false, ['loading' => 'lazy', 'sizes' => '(min-width: 42rem) 50vw, 100vw']);
        } elseif ($diib_house && has_post_thumbnail($diib_house)) {
            echo get_the_post_thumbnail($diib_house, 'large', ['loading' => 'lazy', 'sizes' => '(min-width: 42rem) 50vw, 100vw']);
        } else {
            echo '<img loading="lazy" src="' . esc_url(diib_asset('courtyard-900.jpg')) . '" alt="' . esc_attr__('Diib House taş avlusu', 'diib-house') . '">';
        }
        ?>
        <div>
            <h2><?php esc_html_e('Balıklıgöl’e beş dakika', 'diib-house'); ?></h2>
            <p><?php echo esc_html(diib_hero_text()); ?></p>
            <p><?php esc_html_e('Güne taş avluda başlayın. Balıklıgöl’e, tarihi çarşılara ve Şanlıurfa’nın lezzet duraklarına yürüyerek ulaşın.', 'diib-house'); ?></p>
            <?php if (diib_house_url()) : ?><a class="text-link" href="<?php echo esc_url(diib_house_url()); ?>"><?php esc_html_e('Konağı tanıyın', 'diib-house'); ?></a><?php endif; ?>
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
