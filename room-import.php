<?php
defined('ABSPATH') || exit;

/**
 * Oda kataloğu: hiç oda yoksa 5 oda tipini temadaki gerçek fotoğraflarıyla bir kez oluşturur.
 * Canlı sitede tema etkinleştikten sonra yöneticinin panel ziyaretlerinde, her seferinde bir oda olmak üzere çalışır.
 * Var olan odalara, sayfalara, yazılara ve ayarlara dokunmaz.
 */
function diib_room_catalog() {
    return [
        'standart-oda' => ['Çift Kişilik Standart Oda', 4, 2, 'standart', 'Taş duvarların sıcak tonlarıyla iki kişilik bir konaklama. Şanlıurfa’nın tarihi merkezini keşfetmek için Diib House’un standart oda seçeneği.', ['Çift kişilik yatak ve taş duvar', 'Pencere kenarındaki çift kişilik yatak']],
        'uc-kisilik-oda' => ['3 Kişilik Aile Odası', 4, 3, 'uc-kisilik', 'Üç kişilik aileler için iki ayrı yataklı oda seçeneği. Galeride bu oda kategorisindeki farklı oda düzenlerini görebilirsiniz.', ['Taş kemer ve çift kişilik yatak', 'Kubbeli tavan ve kemerli nişler', 'Odanın oturma ve yatak alanı', 'İki ayrı yatağın göründüğü oda düzeni']],
        'aile-odasi' => ['4 Kişilik Aile Odası', 1, 4, 'aile', 'Şanlıurfa’yı birlikte keşfeden dört kişilik aileler için Diib House’ta bir konaklama seçeneği.', ['Dört kişilik aile odasında yataklar ve duvar halısı']],
        'genis-aile-odasi' => ['6 Kişilik Aile Odası', 1, 6, 'genis-aile', 'Altı kişiye kadar konaklama sunan aile odası. Yatak alanları ve taş duvar detayları için fotoğraf galerisine göz atın.', ['Pencere yanındaki çift kişilik yatak', 'Taş duvarın yanındaki tek kişilik yatak', 'Aydınlatmalı niş ve çift kişilik yatak', 'Geniş aile odasında birden fazla yatak']],
        'hamamli-tas-oda' => ['Hamamlı Taş Oda', 1, 0, 'hamamli', 'Taş duvarlı yatak alanı ve geleneksel hamam bölümü bulunan oda. Kişi kapasitesini rezervasyon öncesinde otelle teyit edebilirsiniz.', ['Hamamlı taş odanın yatak alanı', 'Taş duvarlı hamam bölümü']],
    ];
}

function diib_import_room_image($slug, $alt, $parent) {
    $existing = get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'name' => $slug, 'fields' => 'ids', 'posts_per_page' => 1]);
    if ($existing && wp_attachment_is_image($existing[0])) {
        return $existing[0];
    }
    $source = get_theme_file_path('assets/catalog/' . $slug . '.jpg');
    $temp = wp_tempnam($source);
    if (!$temp || !copy($source, $temp)) {
        if ($temp) {
            wp_delete_file($temp);
        }
        return 0;
    }
    $id = media_handle_sideload(['name' => $slug . '.jpg', 'tmp_name' => $temp], $parent, $alt, ['post_name' => $slug]);
    if (is_wp_error($id)) {
        wp_delete_file($temp);
        return 0;
    }
    update_post_meta($id, '_wp_attachment_image_alt', $alt);
    return $id;
}

/** Eksik ilk odayı oluşturur; her çağrıda en fazla bir oda (zaman aşımına düşmemek için). Bitince true döner. */
function diib_import_rooms($limit = 1) {
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $order = 0;
    foreach (diib_room_catalog() as $slug => [$title, $inventory, $capacity, $prefix, $description, $alts]) {
        if (get_page_by_path($slug, OBJECT, 'diib_room')) {
            $order++;
            continue;
        }
        if ($limit-- <= 0) {
            return false;
        }
        $id = wp_insert_post(wp_slash([
            'post_type' => 'diib_room',
            'post_name' => $slug,
            'post_title' => $title,
            'post_content' => $description,
            'post_excerpt' => $description,
            'post_status' => 'publish',
            'menu_order' => $order++,
        ]), true);
        if (is_wp_error($id)) {
            return false;
        }
        $images = [];
        foreach ($alts as $index => $alt) {
            $image = diib_import_room_image($prefix . '-' . ($index + 1), $alt, $id);
            if ($image) {
                $images[] = $image;
            }
        }
        if ($images) {
            set_post_thumbnail($id, array_shift($images));
        }
        update_post_meta($id, '_diib_gallery', $images);
        update_post_meta($id, '_diib_inventory', $inventory);
        if ($capacity) {
            update_post_meta($id, '_diib_capacity', $capacity);
        }
        update_post_meta($id, 'rank_math_title', $title . ' | Diib House Şanlıurfa');
        update_post_meta($id, 'rank_math_description', $description);
        update_post_meta($id, 'rank_math_focus_keyword', $title . ' Şanlıurfa');
    }
    $titles = (array) get_option('rank-math-options-titles', []);
    $titles += [
        'pt_diib_room_title' => '%title% %sep% Diib House Şanlıurfa',
        'pt_diib_room_description' => '%excerpt%',
        'pt_diib_room_archive_title' => 'Şanlıurfa Butik Otel Odaları | Diib House',
        'pt_diib_room_archive_description' => 'Diib House’un Şanlıurfa’daki çift kişilik, aile ve hamamlı taş odalarını fotoğrafları ve kapasiteleriyle karşılaştırın.',
    ];
    update_option('rank-math-options-titles', $titles);
    return true;
}

add_action('admin_init', function () {
    global $pagenow;
    if (get_option('diib_rooms_imported') || !current_user_can('manage_options') || wp_doing_ajax()) {
        return;
    }
    // Canlı Önizleme'de çalışma: yalnızca tema gerçekten etkinken içe aktar.
    if ('customize.php' === $pagenow || is_customize_preview() || get_option('stylesheet') !== get_stylesheet()) {
        return;
    }
    if (!get_option('diib_rooms_import_started')) {
        if (get_posts(['post_type' => 'diib_room', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids'])) {
            update_option('diib_rooms_imported', 'existing');
            return;
        }
        update_option('diib_rooms_import_started', gmdate('c'), false);
    }
    $lock = (int) get_option('diib_rooms_import_lock');
    if ($lock && time() - $lock > 120) {
        delete_option('diib_rooms_import_lock');
    }
    if (!add_option('diib_rooms_import_lock', time(), '', false)) {
        return;
    }
    try {
        if (diib_import_rooms(1)) {
            update_option('diib_rooms_imported', gmdate('c'));
        }
    } finally {
        delete_option('diib_rooms_import_lock');
    }
});
