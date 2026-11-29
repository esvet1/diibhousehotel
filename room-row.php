<?php
/** Sık oda satırı: küçük fotoğraf, ad, kısa bilgi, fiyat ve talep butonu. */
$diib_slug = get_post_field('post_name', get_the_ID());
?>
<li class="room-row" data-capacity="<?php echo esc_attr(diib_room_capacity_value()); ?>">
    <a class="room-thumb" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php echo diib_image(get_the_ID(), 'medium_large', ['sizes' => '(min-width: 64rem) 12rem, 6.5rem', 'alt' => '']); ?></a>
    <div class="room-main">
        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <p class="room-facts"><?php echo esc_html(diib_room_facts()); ?></p>
        <?php echo diib_room_price_html(); ?>
    </div>
    <?php diib_booking_link(esc_html__('Sor', 'diib-house') . '<span class="screen-reader-text"> ' . esc_html(get_the_title()) . '</span>', 'room-ask', $diib_slug); ?>
</li>
