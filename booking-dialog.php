<?php
/** WhatsApp rezervasyon talebi formu. Gönderilen bir rezervasyon değil, resepsiyona hazır mesajdır. */
$diib_rooms = diib_rooms_query();
?>
<dialog class="booking" id="diib-booking" aria-labelledby="diib-booking-title" data-whatsapp="<?php echo esc_attr(diib_whatsapp_number()); ?>">
    <form method="dialog" class="booking-form" novalidate>
        <div class="booking-head">
            <h2 id="diib-booking-title"><?php esc_html_e('Rezervasyon talebi', 'diib-house'); ?></h2>
            <button type="button" class="booking-close" data-booking-close><?php esc_html_e('Kapat', 'diib-house'); ?></button>
        </div>
        <label for="diib-room"><?php esc_html_e('Oda', 'diib-house'); ?></label>
        <select id="diib-room" name="room">
            <option value="" data-capacity="0"><?php esc_html_e('Fark etmez, uygun odayı önerin', 'diib-house'); ?></option>
            <?php while ($diib_rooms->have_posts()) : $diib_rooms->the_post(); ?>
                <option value="<?php echo esc_attr(get_post_field('post_name')); ?>" data-capacity="<?php echo esc_attr(diib_room_capacity_value()); ?>"><?php the_title(); ?></option>
            <?php endwhile; wp_reset_postdata(); ?>
        </select>
        <div class="two">
            <div><label for="diib-in"><?php esc_html_e('Giriş', 'diib-house'); ?></label><input type="date" id="diib-in" name="in" required></div>
            <div><label for="diib-out"><?php esc_html_e('Çıkış', 'diib-house'); ?></label><input type="date" id="diib-out" name="out" required></div>
        </div>
        <div class="two">
            <div><label for="diib-adults"><?php esc_html_e('Yetişkin', 'diib-house'); ?></label>
                <select id="diib-adults" name="adults"><?php for ($i = 1; $i <= 10; $i++) printf('<option%s>%d</option>', 2 === $i ? ' selected' : '', $i); ?></select></div>
            <div><label for="diib-children"><?php esc_html_e('Çocuk', 'diib-house'); ?></label>
                <select id="diib-children" name="children"><?php for ($i = 0; $i <= 6; $i++) printf('<option>%d</option>', $i); ?></select></div>
        </div>
        <label for="diib-name"><?php esc_html_e('Ad soyad', 'diib-house'); ?></label>
        <input id="diib-name" name="name" autocomplete="name" required>
        <p class="booking-error" role="alert" data-booking-error></p>
        <button type="submit" class="button whatsapp"><?php esc_html_e('WhatsApp ile gönder', 'diib-house'); ?></button>
        <p class="booking-note"><?php esc_html_e('Bu bir talep mesajıdır. Mesajı WhatsApp’ta siz gönderirsiniz; rezervasyonunuz resepsiyon onayladığında kesinleşir.', 'diib-house'); ?></p>
    </form>
</dialog>
