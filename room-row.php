<?php
/** Büyük fotoğraflı oda kartı: fotoğraf, ad, kısa bilgi, fiyat ve talep butonu. */
$diib_slug = get_post_field('post_name', get_the_ID());
$diib_first = !empty($args['first']);
?>
<li class="rcard" data-capacity="<?php echo esc_attr(diib_room_capacity_value()); ?>">
    <a class="rcard-link" href="<?php the_permalink(); ?>">
        <span class="rcard-photo"><?php echo diib_image(get_the_ID(), 'large', [
            'sizes' => '(min-width: 64rem) 24rem, (min-width: 42rem) 45vw, 86vw',
            'alt' => get_the_title(),
            'loading' => $diib_first ? 'eager' : 'lazy',
            'fetchpriority' => $diib_first ? 'high' : 'auto',
        ]); ?></span>
        <span class="rcard-body">
            <span class="rcard-title"><?php the_title(); ?></span>
            <span class="rcard-facts"><?php echo esc_html(diib_room_facts()); ?></span>
            <?php echo diib_room_price_html(); ?>
        </span>
    </a>
    <?php diib_booking_link(esc_html__('Talep gönder', 'diib-house') . '<span class="screen-reader-text">: ' . esc_html(get_the_title()) . '</span>', 'rcard-ask', $diib_slug); ?>
</li>
