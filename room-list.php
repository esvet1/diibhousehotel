<?php
/** Kişi sayısına göre süzülebilen oda listesi. $args['exclude'] ile bir oda dışarıda bırakılabilir. */
$diib_rooms = diib_rooms_query($args['exclude'] ?? 0);
if (!$diib_rooms->have_posts()) {
    echo '<p>' . esc_html__('Henüz oda eklenmedi.', 'diib-house') . '</p>';
    return;
}
$diib_filter = ($args['filter'] ?? true) && $diib_rooms->post_count > 2;
?>
<div class="room-list" data-room-list>
    <?php if ($diib_filter) : ?>
        <div class="guest-filter" role="group" aria-label="<?php esc_attr_e('Kaç kişisiniz?', 'diib-house'); ?>">
            <button type="button" data-guests="0" aria-pressed="true"><?php esc_html_e('Tüm odalar', 'diib-house'); ?></button>
            <?php foreach ([2 => '2 kişi', 3 => '3 kişi', 4 => '4 kişi', 5 => '5–6 kişi'] as $diib_n => $diib_label) : ?>
                <button type="button" data-guests="<?php echo (int) $diib_n; ?>" aria-pressed="false"><?php echo esc_html($diib_label); ?></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <ul class="room-rows">
        <?php while ($diib_rooms->have_posts()) : $diib_rooms->the_post(); get_template_part('room-row'); endwhile; wp_reset_postdata(); ?>
    </ul>
    <p class="room-empty" hidden><?php esc_html_e('Bu kişi sayısına uygun oda listede yok. Birden fazla oda için bize yazın.', 'diib-house'); ?></p>
    <p class="room-note"><?php esc_html_e('Fiyatlar oda başına gecelik fiyattır. Müsaitlik ve kesin fiyat resepsiyon tarafından teyit edilir.', 'diib-house'); ?></p>
</div>
