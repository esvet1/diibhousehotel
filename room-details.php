<?php
defined('ABSPATH') || exit;

/**
 * Oda bilgileri: paneldeki "Oda bilgileri" kutusu, kayıt ve ön yüz yardımcıları.
 * Boş bırakılan alan sitede hiç gösterilmez; bilinmeyen bilgi uydurulmaz.
 */
function diib_room_fields() {
    return [
        '_diib_inventory' => ['label' => __('Oda adedi', 'diib-house'), 'type' => 'number'],
        '_diib_capacity' => ['label' => __('Oda başına kişi kapasitesi', 'diib-house'), 'type' => 'number', 'help' => __('Bilinmiyorsa boş bırakın; sitede "kapasite için sorun" yazar.', 'diib-house')],
        '_diib_price' => ['label' => __('Yedek gecelik fiyat (TL)', 'diib-house'), 'type' => 'number', 'help' => __('Fiyat her gün 12:00\'de HMS\'den alınır. Bu alan yalnızca HMS fiyatı alınamazsa kullanılır.', 'diib-house')],
        '_diib_bed' => ['label' => __('Yatak düzeni', 'diib-house'), 'type' => 'text', 'help' => __('Örnek: 1 çift kişilik + 1 tek kişilik', 'diib-house')],
        '_diib_size' => ['label' => __('Büyüklük (m²)', 'diib-house'), 'type' => 'number'],
        '_diib_amenities' => ['label' => __('Oda donanımları', 'diib-house'), 'type' => 'textarea', 'help' => __('Her satıra bir donanım yazın.', 'diib-house')],
    ];
}

function diib_room_meta($key, $id = 0) {
    return get_post_meta($id ?: get_the_ID(), $key, true);
}

function diib_room_capacity_value($id = 0) {
    return (int) diib_room_meta('_diib_capacity', $id);
}

function diib_room_price_value($id = 0) {
    return (int) diib_room_meta('_diib_price', $id);
}

function diib_room_amenities($id = 0) {
    $lines = preg_split('/\r\n|\r|\n/', (string) diib_room_meta('_diib_amenities', $id));
    return array_values(array_filter(array_map('trim', $lines)));
}

function diib_money($value) {
    return '₺' . number_format((int) $value, 0, ',', '.');
}

/** Kapasite satırı. Eski şablonlarla uyum için adı korunur. */
function diib_room_capacity() {
    $capacity = diib_room_capacity_value();
    if ($capacity > 0) {
        printf('<p class="room-capacity">%s</p>', esc_html(sprintf(__('%d kişilik', 'diib-house'), $capacity)));
    }
}

/** "2 kişilik · 1 çift kişilik" gibi kısa bilgi satırı. */
function diib_room_facts($id = 0) {
    $facts = [];
    $capacity = diib_room_capacity_value($id);
    $facts[] = $capacity ? sprintf(__('%d kişilik', 'diib-house'), $capacity) : __('Kapasite için sorun', 'diib-house');
    $bed = trim((string) diib_room_meta('_diib_bed', $id));
    if ($bed) {
        $facts[] = $bed;
    }
    $size = (int) diib_room_meta('_diib_size', $id);
    if ($size) {
        $facts[] = sprintf(__('%d m²', 'diib-house'), $size);
    }
    return implode(' · ', $facts);
}

function diib_room_price_html($id = 0) {
    $price = diib_room_from_price($id);
    if (!$price) {
        return '<span class="price price-ask">' . esc_html__('Fiyat için sorun', 'diib-house') . '</span>';
    }
    if (diib_is_english()) {
        return '<span class="price"><small>From</small> <strong>₺' . esc_html(number_format($price, 0, '.', ',')) . '</strong> <small>per night</small></span>';
    }
    // "Gecelik 1.234 ₺'den başlayan": HMS sayfasındaki ifadeyle aynı.
    return '<span class="price"><small>' . esc_html__('Gecelik', 'diib-house') . '</small> <strong>'
        . esc_html(number_format($price, 0, ',', '.') . ' ₺') . '</strong><small>' . esc_html__('’den başlayan', 'diib-house') . '</small></span>';
}

add_action('add_meta_boxes_diib_room', function () {
    add_meta_box('diib_room_details', __('Oda bilgileri', 'diib-house'), function ($post) {
        wp_nonce_field('diib_room_details', 'diib_room_nonce');
        foreach (diib_room_fields() as $key => $field) {
            $value = get_post_meta($post->ID, $key, true);
            echo '<p><label for="' . esc_attr($key) . '"><strong>' . esc_html($field['label']) . '</strong></label><br>';
            if ('textarea' === $field['type']) {
                printf('<textarea id="%1$s" name="%1$s" rows="5" class="widefat">%2$s</textarea>', esc_attr($key), esc_textarea($value));
            } elseif ('number' === $field['type']) {
                printf('<input type="number" min="1" step="1" id="%1$s" name="%1$s" value="%2$s">', esc_attr($key), esc_attr($value));
            } else {
                printf('<input type="text" class="widefat" id="%1$s" name="%1$s" value="%2$s">', esc_attr($key), esc_attr($value));
            }
            if (!empty($field['help'])) {
                echo '<br><span class="description">' . esc_html($field['help']) . '</span>';
            }
            echo '</p>';
        }
        $ids = wp_parse_id_list(get_post_meta($post->ID, '_diib_gallery', true));
        ?>
        <p><label for="diib-gallery-ids"><strong><?php esc_html_e('Galeri', 'diib-house'); ?></strong></label><br>
            <input id="diib-gallery-ids" name="_diib_gallery" type="text" value="<?php echo esc_attr(implode(',', $ids)); ?>">
            <button class="button" type="button" id="diib-gallery-select"><?php esc_html_e('Görselleri seç', 'diib-house'); ?></button>
        </p>
        <p class="description"><?php esc_html_e('Öne çıkan görsel galerinin ilk sırasında ve oda listesinde görünür.', 'diib-house'); ?></p>
        <?php
    }, 'diib_room', 'normal', 'high');
});

add_action('admin_enqueue_scripts', function () {
    $screen = get_current_screen();
    if (!$screen || 'post' !== $screen->base || 'diib_room' !== $screen->post_type) {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_script('diib-room-admin', diib_asset('room-admin.js'), ['media-editor'], wp_get_theme()->get('Version'), true);
});

add_action('save_post_diib_room', function ($id) {
    if (!isset($_POST['diib_room_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['diib_room_nonce'])), 'diib_room_details')
        || wp_is_post_autosave($id) || wp_is_post_revision($id) || !current_user_can('edit_post', $id)) {
        return;
    }
    foreach (diib_room_fields() as $key => $field) {
        $raw = wp_unslash($_POST[$key] ?? '');
        if ('number' === $field['type']) {
            $value = absint($raw);
        } elseif ('textarea' === $field['type']) {
            $value = sanitize_textarea_field($raw);
        } else {
            $value = sanitize_text_field($raw);
        }
        if ($value) {
            update_post_meta($id, $key, $value);
        } else {
            delete_post_meta($id, $key);
        }
    }
    $ids = wp_parse_id_list(sanitize_text_field(wp_unslash($_POST['_diib_gallery'] ?? '')));
    update_post_meta($id, '_diib_gallery', array_values(array_filter($ids, 'wp_attachment_is_image')));
});

/** Panel oda listesinde kapasite ve fiyat sütunları: fiyatları tek bakışta görmek için. */
add_filter('manage_diib_room_posts_columns', function ($columns) {
    $columns['diib_capacity'] = __('Kapasite', 'diib-house');
    $columns['diib_price'] = __('Gecelik fiyat', 'diib-house');
    return $columns;
});
add_action('manage_diib_room_posts_custom_column', function ($column, $id) {
    if ('diib_capacity' === $column) {
        echo esc_html(diib_room_capacity_value($id) ?: '—');
    } elseif ('diib_price' === $column) {
        $price = diib_room_from_price($id);
        echo esc_html($price ? diib_money($price) : '—');
    }
}, 10, 2);
