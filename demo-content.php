<?php
defined('ABSPATH') || exit;

$pages = [
    'anasayfa' => ['Diib House', 'Balıklıgöl’e beş dakikalık yürüyüş mesafesinde, Şanlıurfa’nın tarihi dokusuna açılan 200 yıllık bir taş konak.'],
    'konak' => ['Konak', 'Taş duvarları, kubbeli tavanları ve avlusuyla Diib House, Şanlıurfa’nın merkezinde bir butik otel. Bir kahve molası için avluya çıkın, ardından tarihi çarşıları ve Balıklıgöl’ü yürüyerek keşfedin.'],
    'iletisim' => ['İletişim', 'Yusufpaşa, 926. Sk. No. 32, 63200 Eyyübiye / Şanlıurfa'],
];

foreach ($pages as $slug => [$title, $content]) {
    if (!get_page_by_path($slug)) {
        wp_insert_post([
            'post_type' => 'page',
            'post_name' => $slug,
            'post_title' => $title,
            'post_content' => $content,
            'post_status' => 'publish',
        ]);
    }
}

$home = get_page_by_path('anasayfa');
if ($home && !get_option('page_on_front')) {
    update_option('page_on_front', $home->ID);
    update_option('show_on_front', 'page');
}
if (!get_option('permalink_structure')) {
    update_option('permalink_structure', '/%postname%/');
    flush_rewrite_rules(false);
}

$rooms = [
    'standart-oda' => ['Standart Oda', 'Şanlıurfa’yı keşfettikten sonra dinlenebileceğiniz, tarihi konağın dokusunu taşıyan bir oda.', 'standard.jpg'],
    'suit-oda' => ['Suit Oda', 'Tarihi konakta şehir manzarası eşliğinde konforlu bir konaklama.', 'suite.jpg'],
    'aile-odasi' => ['Aile Odası', 'Aileler için konağın daha geniş konaklama seçeneği.', 'courtyard.jpg'],
];

foreach ($rooms as $slug => [$title, $content, $photo]) {
    if (!get_page_by_path($slug, OBJECT, 'diib_room')) {
        wp_insert_post([
            'post_type' => 'diib_room',
            'post_name' => $slug,
            'post_title' => $title,
            'post_content' => $content,
            'post_status' => 'publish',
            'meta_input' => ['_diib_photo' => $photo],
        ]);
    }
}

