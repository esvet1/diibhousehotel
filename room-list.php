<?php
/**
 * Oda kartları. $args: 'layout' => 'carousel' (yana kaydırılan) | 'grid',
 * 'filter' => kişi süzgeci, 'exclude' => dışarıda bırakılacak oda.
 */
$diib_rooms = diib_rooms_query($args['exclude'] ?? 0);
if (!$diib_rooms->have_posts()) {
    echo '<p>' . esc_html__('Henüz oda eklenmedi.', 'diib-house') . '</p>';
    return;
}
$diib_layout = $args['layout'] ?? 'carousel';
$diib_filter = ($args['filter'] ?? true) && $diib_rooms->post_count > 2;
?>
<div class="room-list layout-<?php echo esc_attr($diib_layout); ?>" data-room-list>
    <?php if ($diib_filter) : ?>
        <div class="guest-filter" role="group" aria-label="<?php esc_attr_e('Kaç kişisiniz?', 'diib-house'); ?>">
            <button type="button" data-guests="0" aria-pressed="true"><?php esc_html_e('Tüm odalar', 'diib-house'); ?></button>
            <?php foreach ([2 => __('2 kişi', 'diib-house'), 3 => __('3 kişi', 'diib-house'), 4 => __('4 kişi', 'diib-house'), 5 => __('5-6 kişi', 'diib-house')] as $diib_n => $diib_label) : ?>
                <button type="button" data-guests="<?php echo (int) $diib_n; ?>" aria-pressed="false"><?php echo esc_html($diib_label); ?></button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <ul class="rcards" <?php if ('carousel' === $diib_layout) echo 'data-carousel tabindex="0" aria-label="' . esc_attr__('Odalar, yana kaydırın', 'diib-house') . '"'; ?>>
        <?php $diib_i = 0; while ($diib_rooms->have_posts()) : $diib_rooms->the_post();
            get_template_part('room-row', null, ['first' => 0 === $diib_i++ && !empty($args['eager'])]);
        endwhile; wp_reset_postdata(); ?>
    </ul>
    <?php if ('carousel' === $diib_layout) : ?><div class="rcard-dots" data-dots aria-hidden="true"></div><?php endif; ?>
    <p class="room-empty" hidden><?php esc_html_e('Bu kişi sayısına uygun oda listede yok. Birden fazla oda için bize yazın.', 'diib-house'); ?></p>
    <p class="room-note"><?php esc_html_e('Fiyatlar oda başına gecelik başlangıç fiyatıdır ve tarihe göre değişir. Müsaitlik ve kesin fiyat resepsiyon tarafından teyit edilir.', 'diib-house'); ?></p>
</div>
