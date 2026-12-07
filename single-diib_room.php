<?php get_header(); ?>
<?php while (have_posts()) : the_post(); ?>
    <?php
    $diib_id = get_the_ID();
    $diib_slides = [];
    if (has_post_thumbnail()) {
        $diib_slides[] = get_post_thumbnail_id();
    }
    $diib_gallery = get_post_meta($diib_id, '_diib_gallery', true);
    if ('' === $diib_gallery) {
        $diib_found = get_post_gallery($diib_id, false);
        $diib_gallery = $diib_found['ids'] ?? [];
    }
    foreach (wp_parse_id_list($diib_gallery) as $diib_image) {
        if (!in_array($diib_image, $diib_slides, true)) {
            $diib_slides[] = $diib_image;
        }
    }
    $diib_amenities = diib_room_amenities();
    ?>
    <article class="room-page">
        <?php if ($diib_slides) : ?>
            <div class="gallery" data-gallery>
                <div class="gallery-track" tabindex="0" aria-label="<?php esc_attr_e('Oda fotoğrafları, yana kaydırın', 'diib-house'); ?>">
                    <?php foreach ($diib_slides as $diib_index => $diib_image) : ?>
                        <figure class="gallery-slide"><?php echo wp_get_attachment_image($diib_image, 'large', false, [
                            'loading' => $diib_index ? 'lazy' : 'eager',
                            'fetchpriority' => $diib_index ? 'auto' : 'high',
                            'sizes' => '(min-width: 64rem) 64rem, 100vw',
                        ]); ?></figure>
                    <?php endforeach; ?>
                </div>
                <?php if (count($diib_slides) > 1) : ?>
                    <button class="gallery-prev" type="button" aria-label="<?php esc_attr_e('Önceki fotoğraf', 'diib-house'); ?>">‹</button>
                    <button class="gallery-next" type="button" aria-label="<?php esc_attr_e('Sonraki fotoğraf', 'diib-house'); ?>">›</button>
                    <p class="gallery-count" aria-live="polite"><span data-gallery-current>1</span> / <?php echo count($diib_slides); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="shell room-body">
            <a class="text-link back-link" href="<?php echo esc_url(diib_rooms_url()); ?>">← <?php esc_html_e('Tüm odalar', 'diib-house'); ?></a>
            <h1 class="page-title"><?php the_title(); ?></h1>
            <p class="room-facts"><?php echo esc_html(diib_room_facts()); ?></p>
            <div class="room-buy">
                <?php echo diib_room_price_html(); ?>
                <?php diib_booking_link(esc_html__('Bu oda için talep gönder', 'diib-house'), 'button', get_post_field('post_name')); ?>
            </div>
            <div class="detail-grid">
                <div class="prose"><?php the_content(); ?></div>
                <?php if ($diib_amenities) : ?>
                    <aside class="amenities">
                        <h2><?php esc_html_e('Odada', 'diib-house'); ?></h2>
                        <ul><?php foreach ($diib_amenities as $diib_item) : ?><li><?php echo esc_html($diib_item); ?></li><?php endforeach; ?></ul>
                    </aside>
                <?php endif; ?>
            </div>
            <?php
            $diib_src = get_post_field('post_name', diib_source_room_id(get_the_ID()));
            $diib_more = 'hamamli-tas-oda' === $diib_src ? ['sanliurfa-hamamli-otel', __('Hamamlı oda hakkında daha fazlası', 'diib-house')]
                : (in_array($diib_src, ['uc-kisilik-oda', 'aile-odasi', 'genis-aile-odasi'], true) ? ['sanliurfa-aile-oteli', __('Ailelerle konaklama hakkında', 'diib-house')] : null);
            if ($diib_more && ($diib_more_url = diib_page_url($diib_more[0]))) : ?>
                <p><a class="text-link" href="<?php echo esc_url($diib_more_url); ?>"><?php echo esc_html($diib_more[1]); ?></a></p>
            <?php endif; ?>
            <p class="room-note"><?php esc_html_e('Talebiniz WhatsApp üzerinden resepsiyona iletilir. Müsaitlik ve kesin fiyat resepsiyon tarafından teyit edilir.', 'diib-house'); ?></p>
            <?php if (function_exists('diib_reviews_section')) { diib_reviews_section(); } ?>
            <section class="other-rooms" aria-labelledby="other-rooms">
                <h2 id="other-rooms"><?php esc_html_e('Diğer odalar', 'diib-house'); ?></h2>
                <?php get_template_part('room-list', null, ['exclude' => $diib_id, 'filter' => false, 'layout' => 'carousel']); ?>
            </section>
        </div>
    </article>
<?php endwhile; ?>
<?php get_footer(); ?>
