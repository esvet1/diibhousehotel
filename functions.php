<?php
defined('ABSPATH') || exit;

function diib_setup() {
    load_theme_textdomain('diib-house', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');
    // Oda kartları için telefona uygun ara boyutlar (480 ve 640 px genişlik, oran korunur).
    add_image_size('diib-card-480', 480, 0);
    add_image_size('diib-card-640', 640, 0);
    add_theme_support('custom-logo', ['height' => 96, 'width' => 160, 'flex-height' => true, 'flex-width' => true]);
    add_theme_support('html5', ['caption', 'gallery', 'search-form', 'style', 'script']);
    // Eski temalardan otomatik taşınan menüler kullanılmasın diye yeni bir menü yeri.
    register_nav_menu('diib-main', __('Diib House ana menü', 'diib-house'));
}
add_action('after_setup_theme', 'diib_setup');

function diib_is_demo() {
    return (bool) apply_filters('diib_is_demo', 'demo.diibhouse.com' === wp_parse_url(home_url(), PHP_URL_HOST));
}

add_filter('wp_headers', function ($headers) {
    // Temel güvenlik başlıkları
    $headers['X-Content-Type-Options'] = 'nosniff';
    $headers['X-Frame-Options'] = 'SAMEORIGIN';
    $headers['Referrer-Policy'] = 'strict-origin-when-cross-origin';
    if (is_ssl()) {
        $headers['Strict-Transport-Security'] = 'max-age=31536000';
    }
    if (diib_is_demo()) {
        $headers['X-Robots-Tag'] = 'noindex, nofollow, noarchive';
    }
    return $headers;
});

add_filter('wp_robots', function ($robots) {
    if (diib_is_demo()) {
        $robots['noindex'] = true;
        $robots['nofollow'] = true;
    }
    return $robots;
}, 99);

function diib_register_rooms() {
    register_post_type('diib_room', [
        'labels' => [
            'name' => __('Odalar', 'diib-house'),
            'singular_name' => __('Oda', 'diib-house'),
            'add_new_item' => __('Yeni oda ekle', 'diib-house'),
            'edit_item' => __('Odayı düzenle', 'diib-house'),
        ],
        'public' => true,
        'has_archive' => 'odalar',
        'rewrite' => ['slug' => 'odalar', 'with_front' => false],
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-building',
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions'],
    ]);
}
add_action('init', 'diib_register_rooms');

require get_theme_file_path('lang-en.php');
require get_theme_file_path('en-content.php');
require get_theme_file_path('tr-guides.php');
require get_theme_file_path('tr-guides-2.php');
require get_theme_file_path('legal-pages.php');
require get_theme_file_path('room-details.php');
require get_theme_file_path('room-rates.php');
require get_theme_file_path('room-import.php');

add_action('pre_get_posts', function ($query) {
    if (!is_admin() && $query->is_main_query() && $query->is_post_type_archive('diib_room')) {
        $query->set('orderby', ['menu_order' => 'ASC', 'ID' => 'ASC']);
    }
});

add_action('wp_loaded', function () {
    // Tema her güncellendiğinde adres kurallarını bir kez yeniler; /odalar/ adresleri 404 vermesin.
    $version = wp_get_theme(get_template())->get('Version');
    if ($version !== get_option('diib_room_rewrite_revision')) {
        flush_rewrite_rules(false);
        update_option('diib_room_rewrite_revision', $version);
        // Sunucunun PHP önbelleği eski tema kodunu tutmasın: sürüm değişince önbelleği temizle.
        // style.css her istekte yeniden okunduğu için bu kontrol önbellekteki eski kodla da çalışır.
        if (function_exists('opcache_reset')) {
            @opcache_reset();
        }
    }
    if (diib_is_demo() && !get_option('diib_catalog_revision') && !wp_installing()) {
        require get_theme_file_path('demo-catalog.php');
    }
    if (diib_is_demo() && defined('RANK_MATH_VERSION')) {
        // Rank Math's built-in Skip Now option keeps local SEO features available.
        add_option('rank_math_registration_skip', true);
    }
}, 20);

add_filter('rank_math/frontend/robots', function ($robots) {
    if (diib_is_demo()) {
        $robots['index'] = 'noindex';
        $robots['follow'] = 'nofollow';
    }
    return $robots;
}, PHP_INT_MAX);

add_action('template_redirect', function () {
    global $wp;
    if (!is_404()) {
        return;
    }
    $path = trim($wp->request, '/');
    if (get_option('diib_redirect_old_suite') && 'odalar/suit-oda' === $path) {
        wp_safe_redirect(diib_rooms_url(), 301);
        exit;
    }
    // Eski temadan kalan, Google'da hâlâ görünen adresler: en yakın yeni sayfaya kalıcı yönlendirme.
    $old = [
        'foto-galeri' => diib_rooms_url(),
        'visyon-misyon' => diib_house_url() ?: home_url('/'),
        'sikca-sorulan-sorular' => diib_house_url() ?: home_url('/'),
        'ana-sayfa-1' => home_url('/'),
        'haberler' => diib_guide_url() ?: home_url('/'),
    ];
    if (isset($old[$path])) {
        wp_safe_redirect($old[$path], 301);
        exit;
    }
}, 1);

function diib_asset($name) {
    return get_theme_file_uri('assets/' . $name);
}

add_action('wp_head', function () {
    // İlk ekranda kullanılan üç yazı tipi önceden yüklenir; ana sayfada avlu fotoğrafı da.
    if (is_front_page()) {
        printf('<link rel="preload" as="image" href="%s" type="image/webp" fetchpriority="high">' . "\n", esc_url(diib_asset('hero-konak.webp')));
    }
    foreach (['barlow-condensed-700-tr', 'barlow-condensed-600-tr', 'barlow-400-tr'] as $font) {
        printf('<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url(diib_asset('fonts/' . $font . '.woff2')));
    }
}, 2);

add_action('wp_enqueue_scripts', function () {
    $version = wp_get_theme()->get('Version');
    wp_enqueue_style('diib-site', diib_asset('site.css'), [], $version);
    $deps = [];
    if (is_front_page()) {
        // GSAP yalnızca ana sayfadaki tek giriş animasyonu için yüklenir.
        wp_enqueue_script('diib-gsap', diib_asset('gsap.js'), [], '3.13.0', ['in_footer' => true, 'strategy' => 'defer']);
        $deps[] = 'diib-gsap';
    }
    wp_enqueue_script('diib-site', diib_asset('site.js'), $deps, $version, ['in_footer' => true, 'strategy' => 'defer']);
    wp_localize_script('diib-site', 'diibText', diib_js_strings());
});

/**
 * Eski temanın eklentisi (WT Tema Ayar / insur-addon) slider, sayaç, karusel gibi dosyalarını her sayfaya
 * ekliyor; bu tema hiçbirini kullanmıyor. Eklenti geri dönüş için açık kalabilsin diye dosyaları
 * yalnızca bu tema etkinken ziyaretçi sayfalarından çıkarıyoruz. Ardından jQuery'ye bağlı bir
 * dosya kalmadıysa jQuery de yüklenmez.
 */
function diib_unused_asset($src) {
    return is_string($src) && false !== strpos($src, '/plugins/insur-addon/');
}

function diib_trim_assets() {
    if (is_admin()) {
        return;
    }
    foreach ([wp_styles(), wp_scripts()] as $deps) {
        foreach ((array) $deps->queue as $handle) {
            if (isset($deps->registered[$handle]) && diib_unused_asset($deps->registered[$handle]->src)) {
                $deps->dequeue($handle);
            }
        }
    }
    $scripts = wp_scripts();
    $needs = function ($handle) use (&$needs, $scripts) {
        $item = $scripts->registered[$handle] ?? null;
        if (!$item) return false;
        foreach ($item->deps as $dep) {
            if ('jquery' === $dep || 'jquery-core' === $dep || $needs($dep)) return true;
        }
        return false;
    };
    foreach ((array) $scripts->queue as $handle) {
        if (!in_array($handle, ['jquery', 'jquery-core', 'jquery-migrate'], true) && $needs($handle)) {
            // Hâlâ gerekiyorsa (ör. Chaty) jQuery sayfanın çizilmesini bekletmesin: sona ve ertelenmiş.
            foreach (['jquery', 'jquery-core', 'jquery-migrate'] as $jq) {
                if (empty($scripts->registered[$jq]->extra['before']) && empty($scripts->registered[$jq]->extra['after'])) {
                    $scripts->add_data($jq, 'group', 1);
                    $scripts->add_data($jq, 'strategy', 'defer');
                }
            }
            return;
        }
    }
    foreach (['jquery', 'jquery-core', 'jquery-migrate'] as $handle) {
        $scripts->dequeue($handle);
    }
}
add_action('wp_enqueue_scripts', 'diib_trim_assets', PHP_INT_MAX);
add_action('wp_print_footer_scripts', 'diib_trim_assets', 1);

/** Chaty'nin stil dosyası sayfanın çizilmesini bekletmesin; düğmeler zaten sonradan gelir. */
add_filter('style_loader_tag', function ($tag, $handle, $href) {
    if (false !== strpos((string) $href, '/plugins/chaty/') && false === strpos($tag, 'onload=')) {
        $tag = str_replace("media='all'", "media='print' onload=\"this.media='all'\"", $tag);
        $tag = str_replace('media="all"', 'media="print" onload="this.media=\'all\'"', $tag);
    }
    return $tag;
}, 10, 3);

function diib_whatsapp_number() {
    $number = preg_replace('/\D+/', '', (string) get_theme_mod('diib_whatsapp', '905052296263'));
    return $number ?: '905052296263';
}

function diib_booking() {
    return get_theme_mod('diib_booking') ?: 'https://wa.me/' . diib_whatsapp_number();
}

function diib_phone() {
    return get_theme_mod('diib_phone', '+90 505 229 62 63') ?: '+90 505 229 62 63';
}

function diib_email() {
    return sanitize_email(get_theme_mod('diib_email', 'info@diibhouse.com')) ?: 'info@diibhouse.com';
}

/** E-posta bağlantısının gideceği adres. Boşsa sitede görünen adres kullanılır. */
function diib_email_to() {
    return sanitize_email(get_theme_mod('diib_email_to', '')) ?: diib_email();
}

function diib_instagram() {
    return get_theme_mod('diib_instagram', 'https://www.instagram.com/diiburfa/');
}

function diib_guide_url() {
    $blog = (int) get_option('page_for_posts');
    return $blog ? get_permalink($blog) : '';
}

function diib_rooms_query($exclude = 0) {
    return new WP_Query([
        'post_type' => 'diib_room',
        'posts_per_page' => 30,
        'post__not_in' => $exclude ? [$exclude] : [],
        'orderby' => ['menu_order' => 'ASC', 'ID' => 'ASC'],
        'no_found_rows' => true,
    ]);
}

/** Rezervasyon talebini açan bağlantı. JavaScript yoksa doğrudan WhatsApp'a gider. */
function diib_booking_link($label, $class = 'button', $room = '') {
    printf('<a class="%1$s" href="%2$s" data-booking%3$s>%4$s</a>',
        esc_attr($class), esc_url(diib_booking()), $room ? ' data-room="' . esc_attr($room) . '"' : '', $label);
}

function diib_rooms_url() {
    return get_post_type_archive_link('diib_room');
}

/** Sayfa adresi. Birden fazla ad verilebilir: ilk bulunan sayfa kullanılır, hiçbiri yoksa boş döner. */
function diib_page_url(...$slugs) {
    foreach ($slugs as $slug) {
        $page = get_page_by_path($slug);
        $page_id = $page ? apply_filters('wpml_object_id', $page->ID, 'page', true) : 0;
        if ($page_id && function_exists('pll_get_post')) {
            $page_id = pll_get_post($page_id) ?: $page_id;
        }
        if ($page_id && 'publish' === get_post_status($page_id)) {
            return get_permalink($page_id);
        }
    }
    return '';
}

function diib_house_url() {
    return diib_page_url('konak', 'hakkimizda');
}

function diib_house_label() {
    // Demodaki gibi her zaman "Konak"; canlıda Hakkımızda sayfasına gider.
    return __('Konak', 'diib-house');
}

function diib_contact_url() {
    return diib_page_url('iletisim') ?: diib_booking();
}

add_action('customize_register', function ($customizer) {
    $customizer->add_section('diib_hotel', ['title' => __('Otel ayarları', 'diib-house')]);
    $text = [
        'diib_hero_title' => [__('Ana sayfa başlığı', 'diib-house'), 'text', 'sanitize_text_field'],
        'diib_hero_text' => [__('Konak bölümü tanıtım metni', 'diib-house'), 'textarea', 'sanitize_textarea_field'],
        'diib_whatsapp' => [__('WhatsApp numarası (90 ile başlayan)', 'diib-house'), 'text', 'sanitize_text_field'],
        'diib_phone' => [__('Telefon', 'diib-house'), 'text', 'sanitize_text_field'],
        'diib_email' => [__('E-posta (sitede görünen)', 'diib-house'), 'email', 'sanitize_email'],
        'diib_email_to' => [__('E-postaların gideceği adres (boşsa yukarıdaki)', 'diib-house'), 'email', 'sanitize_email'],
        'diib_instagram' => [__('Instagram bağlantısı', 'diib-house'), 'url', 'esc_url_raw'],
        'diib_maps' => [__('Google İşletme Profili / harita bağlantısı', 'diib-house'), 'url', 'esc_url_raw'],
        'diib_checkin' => [__('Giriş saati (SS:DD, ör. 14:00)', 'diib-house'), 'text', 'sanitize_text_field'],
        'diib_checkout' => [__('Çıkış saati (SS:DD, ör. 11:00)', 'diib-house'), 'text', 'sanitize_text_field'],
        'diib_booking' => [__('Rezervasyon bağlantısı (boşsa WhatsApp)', 'diib-house'), 'url', 'esc_url_raw'],
    ];
    foreach ($text as $id => [$label, $type, $sanitize]) {
        $customizer->add_setting($id, ['sanitize_callback' => $sanitize]);
        $customizer->add_control($id, ['section' => 'diib_hotel', 'label' => $label, 'type' => $type]);
    }
    $customizer->add_setting('diib_hero_image', ['sanitize_callback' => 'absint']);
    $customizer->add_control(new WP_Customize_Media_Control($customizer, 'diib_hero_image', [
        'section' => 'diib_hotel',
        'label' => __('Konak bölümü fotoğrafı', 'diib-house'),
        'mime_type' => 'image',
    ]));
});

/** Ana sayfa fotoğrafı: panelden seçilen görsel, yoksa temadaki avlu fotoğrafı. */
function diib_hero_image($class = 'hero-image') {
    $id = (int) get_theme_mod('diib_hero_image');
    if ($id && wp_attachment_is_image($id)) {
        return wp_get_attachment_image($id, 'full', false, [
            'class' => $class, 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw', 'decoding' => 'async',
        ]);
    }
    return sprintf('<img class="%1$s" src="%2$s" srcset="%3$s 900w, %2$s 1800w" sizes="100vw" alt="" width="1800" height="1195" fetchpriority="high" decoding="async">',
        esc_attr($class), esc_url(diib_asset('courtyard.jpg')), esc_url(diib_asset('courtyard-900.jpg')));
}

function diib_hero_title() {
    return get_theme_mod('diib_hero_title') ?: __('Şanlıurfa’da tarihi taş konak otel', 'diib-house');
}

function diib_hero_text() {
    // Sayfa içeriği kullanılmaz: canlıda ana sayfa Elementor ile kurulu ve metni karmaşık.
    return get_theme_mod('diib_hero_text') ?: __('Balıklıgöl’e yürüme mesafesinde, tarihi bir taş konakta butik otel.', 'diib-house');
}

function diib_image($id, $size = 'large', $attr = []) {
    if (has_post_thumbnail($id)) {
        return get_the_post_thumbnail($id, $size, $attr + ['loading' => 'lazy']);
    }
    $name = get_post_meta($id, '_diib_photo', true);
    if (!in_array($name, ['standard.jpg', 'suite.jpg', 'courtyard.jpg'], true)) {
        return '';
    }
    $alt = 'courtyard.jpg' === $name ? __('Otelin ortak avlusu', 'diib-house') : get_the_title($id);
    return '<img loading="lazy" src="' . esc_url(diib_asset($name)) . '" alt="' . esc_attr($alt) . '">';
}

add_action('after_switch_theme', function () {
    diib_register_rooms();
    flush_rewrite_rules(false);
    if (!diib_is_demo()) {
        return;
    }

    update_option('blog_public', '0');
    require get_theme_file_path('demo-content.php');
});

require get_theme_file_path('schema.php');

/**
 * Elementor uyumu (canlı sitede Elementor kurulu).
 * 1) Ana sayfa her zaman temanın kendi şablonuyla çizilir; Elementor'un sayfa şablonu (tam genişlik/canvas) bunu ezmez.
 * 2) Elementor ile kurulmamış sayfalarda Elementor'un genel kit stilleri (yazı tipi, başlık renkleri) uygulanmaz.
 */
add_filter('template_include', function ($template) {
    if (is_front_page() && !is_home()) {
        $own = get_theme_file_path('front-page.php');
        if (file_exists($own)) {
            return $own;
        }
    }
    return $template;
}, 999);

function diib_is_elementor_page() {
    if (is_front_page() || !is_singular()) {
        return false;
    }
    return 'builder' === get_post_meta(get_queried_object_id(), '_elementor_edit_mode', true);
}

add_filter('body_class', function ($classes) {
    if (diib_is_elementor_page()) {
        return $classes;
    }
    return array_values(array_filter($classes, function ($class) {
        return !preg_match('/^elementor-(kit-\d+|default|template-[\w-]+|page(-\d+)?)$/', $class);
    }));
}, 999);

/**
 * Marka: kahverengi levhada altın Diib işareti ve otel adı.
 * Panelden (Özelleştir > Site Kimliği) logo yüklenirse işaretin yerine o kullanılır.
 */
function diib_brand() {
    $custom = (int) get_theme_mod('custom_logo');
    $mark = $custom && wp_attachment_is_image($custom)
        ? wp_get_attachment_image($custom, 'medium', false, ['class' => 'brand-mark', 'alt' => '', 'loading' => 'eager'])
        : sprintf('<img class="brand-mark" src="%1$s" srcset="%1$s 160w, %2$s 320w" sizes="48px" alt="" width="160" height="98" decoding="async">',
            esc_url(diib_asset('logo-mark.webp')), esc_url(diib_asset('logo-mark@2x.webp')));
    printf('<a class="brand" href="%s" aria-label="%s">%s<span class="brand-text">DIIB HOUSE<span>ŞANLIURFA</span></span></a>',
        esc_url(home_url('/')), esc_attr__('Diib House ana sayfa', 'diib-house'), $mark);
}

/** Site simgesi: panelden Site Simgesi seçilmediyse Diib işareti kullanılır. */
add_action('wp_head', function () {
    if (has_site_icon()) {
        return;
    }
    printf('<link rel="icon" href="%s" sizes="32x32">' . "\n", esc_url(diib_asset('favicon-32.png')));
    printf('<link rel="icon" href="%s" sizes="512x512">' . "\n", esc_url(diib_asset('icon-512.png')));
    printf('<link rel="apple-touch-icon" href="%s">' . "\n", esc_url(diib_asset('apple-touch-icon.png')));
    echo '<meta name="theme-color" content="#5e321d">' . "\n";
}, 3);

/** Yeni üretilen ara boyutlar JPEG yerine WebP olsun (sunucu desteklemiyorsa WordPress JPEG'de kalır). */
add_filter('image_editor_output_format', function ($formats) {
    $formats['image/jpeg'] = 'image/webp';
    return $formats;
});

/**
 * Daha önce yüklenmiş oda fotoğraflarına yeni kart boyutlarını üretir. Panelde her sayfa
 * açılışında en fazla iki fotoğraf işlenir; bitince bir daha çalışmaz.
 */
add_action('admin_init', function () {
    if (wp_doing_ajax() || get_option('diib_card_sizes_done') === '1' || get_transient('diib_card_sizes_lock')) {
        return;
    }
    set_transient('diib_card_sizes_lock', 1, 60);
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $ids = [];
    foreach (get_posts(['post_type' => 'diib_room', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids']) as $room) {
        $ids[] = (int) get_post_thumbnail_id($room);
        $ids = array_merge($ids, wp_parse_id_list(get_post_meta($room, '_diib_gallery', true)));
    }
    $done = 0;
    foreach (array_unique(array_filter($ids)) as $id) {
        $meta = wp_get_attachment_metadata($id);
        if (!$meta || ($meta['width'] ?? 0) <= 640 || isset($meta['sizes']['diib-card-640']) || get_post_meta($id, '_diib_card_sizes_tried', true)) {
            continue;
        }
        update_post_meta($id, '_diib_card_sizes_tried', 1);
        wp_update_image_subsizes($id);
        if (++$done >= 2) {
            delete_transient('diib_card_sizes_lock');
            return;
        }
    }
    update_option('diib_card_sizes_done', '1', false);
    delete_transient('diib_card_sizes_lock');
});

add_action('send_headers', function () {
    header_remove('X-Powered-By');
});

/** robots.txt: eklentilerin eklediği ikinci "User-agent: *" grubunu tek grupta birleştirir. */
add_filter('robots_txt', function ($output) {
    $rules = [];
    $other = [];
    $group = null;
    foreach (preg_split('/\r?\n/', (string) $output) as $line) {
        $line = trim($line);
        if ('' === $line) {
            continue;
        }
        if (preg_match('/^user-agent:\s*(.+)$/i', $line, $m)) {
            $group = trim($m[1]);
            continue;
        }
        if (preg_match('/^sitemap:/i', $line)) {
            $other[] = $line;
            continue;
        }
        if ('*' === $group) {
            $rules[] = $line;
        } else {
            return $output; // başka botlara özel kurallar varsa dokunma
        }
    }
    return "User-agent: *\n" . implode("\n", array_unique($rules)) . "\n\n" . implode("\n", array_unique($other)) . "\n";
}, 999);

/** Bir kerelik: Hamamlı Taş Oda çift kişilik (kapasite 2). */
add_action('admin_init', function () {
    if (get_option('diib_hamamli_capacity_done')) {
        return;
    }
    $room = get_page_by_path('hamamli-tas-oda', OBJECT, 'diib_room');
    if ($room && !(int) get_post_meta($room->ID, '_diib_capacity', true)) {
        update_post_meta($room->ID, '_diib_capacity', 2);
    }
    update_option('diib_hamamli_capacity_done', 1, false);
});

/**
 * Paylaşım önizlemesi (WhatsApp, Facebook, X): kendi görseli olmayan sayfalarda
 * otelin paylaşım görseli kullanılır. Oda ve yazı görselleri olduğu gibi kalır.
 */
function diib_share_images($network) {
    $alt = __('Diib House Otel, Şanlıurfa: kemerli taş avlu', 'diib-house');
    $wide = ['url' => diib_asset('og-diibhouse.jpg'), 'width' => 1200, 'height' => 630, 'alt' => $alt, 'type' => 'image/jpeg'];
    $tall = ['url' => diib_asset('og-diibhouse-3x4.jpg'), 'width' => 900, 'height' => 1200, 'alt' => $alt, 'type' => 'image/jpeg'];
    // WhatsApp ilk görseli büyük kutu olarak gösterir: önce dikey (3:4). X yatay görsel ister.
    return 'twitter' === $network ? [$wide] : [$tall, $wide];
}

function diib_add_share_images($image, $network) {
    if (!is_object($image) || !method_exists($image, 'add_image') || (method_exists($image, 'has_images') && $image->has_images())) {
        return;
    }
    foreach (diib_share_images($network) as $item) {
        $image->add_image($item);
    }
}
add_action('rank_math/opengraph/facebook/add_additional_images', function ($image) { diib_add_share_images($image, 'facebook'); });
add_action('rank_math/opengraph/twitter/add_additional_images', function ($image) { diib_add_share_images($image, 'twitter'); });

/** Rank Math yoksa temel paylaşım etiketleri. */
add_action('wp_head', function () {
    if (defined('RANK_MATH_VERSION')) {
        return;
    }
    foreach (diib_share_images('facebook') as $item) {
        printf('<meta property="og:image" content="%s"><meta property="og:image:width" content="%d"><meta property="og:image:height" content="%d">' . "\n", esc_url($item['url']), $item['width'], $item['height']);
    }
}, 5);

/** Google yorumları (Trustindex eklentisi kuruluysa). */
function diib_reviews_section($class = '') {
    if (!shortcode_exists('trustindex')) {
        return;
    }
    $html = do_shortcode('[trustindex no-registration=google]');
    // Trustindex stil dosyası sayfa çizimini engellemesin.
    $html = preg_replace('/(<link[^>]+trustindex[^>]+rel="stylesheet"[^>]*?)media="all"/i', '$1media="print" onload="this.media=\'all\'"', $html);
    $html = preg_replace('/(<link[^>]+rel="stylesheet"[^>]+trustindex[^>]*?)media="all"/i', '$1media="print" onload="this.media=\'all\'"', $html);
    if ('' === trim($html)) {
        return;
    }
    $links = [];
    foreach (diib_listings() as $name => $url) {
        $links[] = sprintf('<a href="%s" target="_blank" rel="noopener">%s</a>', esc_url($url), esc_html($name));
    }
    printf('<section class="reviews-section %s" aria-labelledby="reviews-heading"><h2 id="reviews-heading">%s</h2>%s<p class="listings">%s %s</p></section>',
        esc_attr($class), esc_html__('Misafirlerimiz ne diyor?', 'diib-house'), $html,
        esc_html__('Misafir yorumlarımızı şu platformlarda da okuyabilirsiniz:', 'diib-house'), implode(', ', $links));
}

/** Otelin diğer platformlardaki ilanları (şemada sameAs, sayfada yorum bölümünün altında). */
function diib_listings() {
    return [
        'Booking.com' => 'https://www.booking.com/hotel/tr/diib-house.html',
        'Hotels.com' => 'https://tr.hotels.com/ho3529616512/',
        'ETS Tur' => 'https://www.etstur.com/Diib-House-Hotel',
    ];
}

/**
 * Google Ads dönüşümleri: telefon ve WhatsApp tıklamaları (Site Kit'in yüklediği gtag üzerinden).
 * Etiketler Google Ads → Hedefler → Dönüşümler → "Telefon Aramasi" / "Whatsapp" kurulumundan.
 */
add_action('wp_footer', function () {
    if (is_admin()) {
        return;
    }
    ?>
<script>
(function () {
    var ads = 'AW-999212629', labels = { phone: 'xoL6CPizk6gbENWMu9wD', whatsapp: 'JKILCPuzk6gbENWMu9wD' };
    if (typeof window.gtag === 'function') window.gtag('config', ads);
    window.diibConvert = function (kind) {
        if (typeof window.gtag !== 'function' || !labels[kind]) return;
        window.gtag('event', 'conversion', { send_to: ads + '/' + labels[kind], value: 1.0, currency: 'TRY', transport_type: 'beacon' });
    };
    document.addEventListener('click', function (e) {
        var a = e.target.closest && e.target.closest('a[href]');
        if (!a) return;
        var href = a.getAttribute('href') || '';
        if (href.indexOf('tel:') === 0) window.diibConvert('phone');
        else if (/wa\.me|whatsapp\.com/i.test(href)) window.diibConvert('whatsapp');
    }, true);
})();
</script>
    <?php
}, 50);

/** SSS sayfasının adresi (geçerli dilde) ya da boş. */
function diib_faq_url() {
    return diib_page_url('sikca-sorulan-sorular');
}

/** WordPress emoji betiği ve stilleri: tarayıcılar emojiyi kendisi çiziyor, ek istek gereksiz. */
add_action('init', function () {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('wp_enqueue_scripts', 'wp_enqueue_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    add_filter('emoji_svg_url', '__return_false');
});
