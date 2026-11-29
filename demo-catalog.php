<?php
defined('ABSPATH') || exit;

function diib_catalog_upsert($type, $slug, $fields, $replace = false) {
    $existing = get_page_by_path($slug, OBJECT, $type);
    if ($existing && !$replace) {
        return $existing->ID;
    }

    $fields += ['post_type' => $type, 'post_name' => $slug, 'post_status' => 'publish'];
    if ($existing) {
        $fields['ID'] = $existing->ID;
    }
    $id = $existing ? wp_update_post(wp_slash($fields), true) : wp_insert_post(wp_slash($fields), true);
    return is_wp_error($id) ? 0 : $id;
}

function diib_catalog_seo($id, $title, $description, $keyword) {
    foreach (['title' => $title, 'description' => $description, 'focus_keyword' => $keyword] as $key => $value) {
        update_post_meta($id, 'rank_math_' . $key, $value);
    }
}

function diib_catalog_media($slug, $alt, $parent = 0) {
    $existing = get_posts([
        'post_type' => 'attachment',
        'post_status' => 'inherit',
        'name' => $slug,
        'fields' => 'ids',
        'posts_per_page' => 1,
    ]);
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

function diib_import_catalog() {
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';

    $rooms = [
        'standart-oda' => ['Çift Kişilik Standart Oda', 4, 2, 'standart', 'Taş duvarların sıcak tonlarıyla iki kişilik bir konaklama. Şanlıurfa’nın tarihi merkezini keşfetmek için Diib House’un standart oda seçeneği.', ['Çift kişilik yatak ve taş duvar', 'Pencere kenarındaki çift kişilik yatak']],
        'uc-kisilik-oda' => ['3 Kişilik Aile Odası', 4, 3, 'uc-kisilik', 'Üç kişilik aileler için iki ayrı yataklı oda seçeneği. Galeride bu oda kategorisindeki farklı oda düzenlerini görebilirsiniz.', ['Taş kemer ve çift kişilik yatak', 'Kubbeli tavan ve kemerli nişler', 'Odanın oturma ve yatak alanı', 'İki ayrı yatağın göründüğü oda düzeni']],
        'aile-odasi' => ['4 Kişilik Aile Odası', 1, 4, 'aile', 'Şanlıurfa’yı birlikte keşfeden dört kişilik aileler için Diib House’ta bir konaklama seçeneği.', ['Dört kişilik aile odasında yataklar ve duvar halısı']],
        'genis-aile-odasi' => ['6 Kişilik Aile Odası', 1, 6, 'genis-aile', 'Altı kişiye kadar konaklama sunan aile odası. Yatak alanları ve taş duvar detayları için fotoğraf galerisine göz atın.', ['Pencere yanındaki çift kişilik yatak', 'Taş duvarın yanındaki tek kişilik yatak', 'Aydınlatmalı niş ve çift kişilik yatak', 'Geniş aile odasında birden fazla yatak']],
        'hamamli-tas-oda' => ['Hamamlı Taş Oda', 1, 0, 'hamamli', 'Taş duvarlı yatak alanı ve geleneksel hamam bölümü bulunan oda. Kişi kapasitesini rezervasyon öncesinde otelle teyit edebilirsiniz.', ['Hamamlı taş odanın yatak alanı', 'Taş duvarlı hamam bölümü']],
    ];

    $room_ids = [];
    $room_images = [];
    foreach ($rooms as $slug => [$title, $inventory, $capacity, $prefix, $description, $alts]) {
        $id = diib_catalog_upsert('diib_room', $slug, [
            'post_title' => $title,
            'post_content' => $description,
            'post_excerpt' => $description,
            'menu_order' => count($room_ids),
        ], true);
        if (!$id) {
            return false;
        }
        $room_ids[$slug] = $id;
        $images = [];
        foreach ($alts as $index => $alt) {
            $image_id = diib_catalog_media($prefix . '-' . ($index + 1), $alt, $id);
            if (!$image_id) {
                return false;
            }
            $images[] = $image_id;
            $room_images[$prefix . '-' . ($index + 1)] = $image_id;
        }
        set_post_thumbnail($id, array_shift($images));
        update_post_meta($id, '_diib_gallery', $images);
        update_post_meta($id, '_diib_inventory', $inventory);
        if ($capacity) {
            update_post_meta($id, '_diib_capacity', $capacity);
        }
        diib_catalog_seo($id, $title . ' | Diib House Şanlıurfa', $description, $title . ' Şanlıurfa');
    }

    $house = get_page_by_path('konak');
    $general = [];
    foreach (['Konağın resepsiyon alanı', 'Taş kemerlerle çevrili konak avlusu', 'Akşam aydınlatmasıyla konak avlusu', 'Konağın avlusundaki taş çeşme'] as $index => $alt) {
        $slug = 'konak-' . ($index + 1);
        $general[$slug] = diib_catalog_media($slug, $alt, $house->ID ?? 0);
        if (!$general[$slug]) {
            return false;
        }
    }
    if ($house) {
        set_post_thumbnail($house->ID, $general['konak-1']);
        update_post_meta($house->ID, '_diib_house_gallery', array_slice(array_values($general), 1));
    }

    $blog = diib_catalog_upsert('page', 'blog', ['post_title' => 'Şanlıurfa Rehberi']);
    if (!$blog) {
        return false;
    }
    if (!get_option('page_for_posts')) {
        update_option('page_for_posts', $blog);
    }

    $links = [
        '{{rooms}}' => esc_url(diib_rooms_url()),
        '{{house}}' => esc_url(diib_page_url('konak')),
        '{{contact}}' => esc_url(diib_page_url('iletisim')),
        '{{triple}}' => esc_url(get_permalink($room_ids['uc-kisilik-oda'])),
        '{{family}}' => esc_url(get_permalink($room_ids['aile-odasi'])),
        '{{large}}' => esc_url(get_permalink($room_ids['genis-aile-odasi'])),
    ];

    $category = term_exists('sanliurfa-rehberi', 'category');
    if (!$category) {
        $category = wp_insert_term('Şanlıurfa Rehberi', 'category', ['slug' => 'sanliurfa-rehberi']);
    }
    if (is_wp_error($category)) {
        return false;
    }

    $articles = require get_theme_file_path('demo-blog.php');
    foreach ($articles as $slug => [$title, $seo_title, $description, $keyword, $image, $content]) {
        $id = diib_catalog_upsert('post', $slug, [
            'post_title' => $title,
            'post_content' => strtr($content, $links),
            'post_excerpt' => $description,
            'post_category' => [(int) $category['term_id']],
            'comment_status' => 'closed',
            'meta_input' => ['_jetpack_dont_email_post_to_subs' => true, 'jetpack_publicize_feature_enabled' => false],
        ]);
        if (!$id) {
            return false;
        }
        $cover = $general[$image] ?? $room_images[$image] ?? 0;
        if (!has_post_thumbnail($id) && $cover) {
            set_post_thumbnail($id, $cover);
        }
        diib_catalog_seo($id, $seo_title, $description, $keyword);
    }

    $pages = [
        'anasayfa' => ['Diib House | Şanlıurfa’da Tarihi Butik Otel', 'Şanlıurfa’nın tarihi merkezinde, Balıklıgöl’e yürüyerek beş dakika mesafedeki Diib House’u ve taş konaktaki oda seçeneklerini keşfedin.', 'Şanlıurfa butik otel'],
        'konak' => ['Tarihi Taş Konak ve Avlu | Diib House', 'Diib House’un Şanlıurfa’daki tarihi taş konağını, resepsiyonunu ve ortak avlusunu otelin kendi fotoğraflarıyla keşfedin.', 'Şanlıurfa tarihi taş konak'],
        'iletisim' => ['İletişim ve Yol Tarifi | Diib House Şanlıurfa', 'Diib House’un Eyyübiye’deki adresine, yol tarifine, telefonuna ve WhatsApp rezervasyon bağlantısına ulaşın.', 'Diib House iletişim'],
        'blog' => ['Şanlıurfa Gezi ve Konaklama Rehberi | Diib House', 'Balıklıgöl çevresinde yürüyüş, taş konakta konaklama ve Şanlıurfa’da aile odası seçenekleri hakkında Diib House rehberini okuyun.', 'Şanlıurfa gezi rehberi'],
    ];
    foreach ($pages as $slug => $seo) {
        $page = get_page_by_path($slug);
        if ($page) {
            diib_catalog_seo($page->ID, ...$seo);
        }
    }

    $titles = (array) get_option('rank-math-options-titles', []);
    $titles['pt_diib_room_title'] = '%title% %sep% Diib House Şanlıurfa';
    $titles['pt_diib_room_description'] = '%excerpt%';
    $titles['pt_diib_room_archive_title'] = 'Şanlıurfa Butik Otel Odaları | Diib House';
    $titles['pt_diib_room_archive_description'] = 'Diib House’un Şanlıurfa’daki çift kişilik, aile ve hamamlı taş odalarını fotoğrafları ve kapasiteleriyle karşılaştırın.';
    update_option('rank-math-options-titles', $titles);
    if ('en_US' === get_locale()) {
        update_option('WPLANG', 'tr_TR');
    }

    $sample = get_post(1);
    if ($sample && 'hello-world' === $sample->post_name && 'Hello world!' === $sample->post_title
        && false !== strpos($sample->post_content, 'Welcome to WordPress. This is your first post.')) {
        wp_update_post(['ID' => $sample->ID, 'post_status' => 'draft']);
    }

    $suite = get_page_by_path('suit-oda', OBJECT, 'diib_room');
    if ($suite && 'publish' === $suite->post_status) {
        if (is_wp_error(wp_update_post(['ID' => $suite->ID, 'post_status' => 'draft'], true))) {
            return false;
        }
        update_option('diib_redirect_old_suite', '1');
    }
    return true;
}

$started = time();
$lock = (int) get_option('diib_catalog_import_lock');
if ($lock && $started - $lock > 180) {
    delete_option('diib_catalog_import_lock');
}
if (add_option('diib_catalog_import_lock', $started, '', false)) {
    try {
        if (diib_import_catalog()) {
            update_option('diib_catalog_revision', '1');
        }
    } finally {
        delete_option('diib_catalog_import_lock');
    }
}
