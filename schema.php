<?php
defined('ABSPATH') || exit;

/**
 * Yapısal veri (JSON-LD): ana sayfada Hotel, oda sayfalarında HotelRoom.
 * Rank Math yerel işletme türü zaten "Hotel" ise ana sayfada ikinci bir Hotel basılmaz.
 * Kapatmak için: add_filter('diib_schema', '__return_false');
 */
function diib_hotel_id() {
    // Rank Math oteli "#organization" kimliğiyle basıyorsa odalar ona bağlansın.
    return diib_rank_math_hotel() ? home_url('/#organization') : home_url('/#hotel');
}

function diib_rank_math_hotel() {
    $titles = (array) get_option('rank-math-options-titles', []);
    return defined('RANK_MATH_VERSION') && 'Hotel' === ($titles['local_business_type'] ?? '');
}

/** Google İşletme Profili / harita bağlantısı (Özelleştir > Otel ayarları). */
function diib_maps_url() {
    return esc_url_raw(get_theme_mod('diib_maps', 'https://maps.app.goo.gl/8xBhp51w8NHPWUgW9'));
}

function diib_checkin() {
    return trim((string) get_theme_mod('diib_checkin', '14:00')) ?: '14:00';
}

function diib_checkout() {
    return trim((string) get_theme_mod('diib_checkout', '11:00')) ?: '11:00';
}

/** "1.234 ₺ – 2.991 ₺" gibi fiyat aralığı (odaların başlangıç fiyatlarından). */
function diib_price_range() {
    $prices = array_filter(array_map('diib_room_from_price', get_posts(['post_type' => 'diib_room', 'posts_per_page' => -1, 'fields' => 'ids'])));
    if (!$prices) {
        return null;
    }
    $f = fn($p) => number_format($p, 0, ',', '.') . ' ₺';
    return min($prices) === max($prices) ? $f(min($prices)) : $f(min($prices)) . ' – ' . $f(max($prices));
}

function diib_room_count() {
    $count = 0;
    foreach (get_posts(['post_type' => 'diib_room', 'posts_per_page' => -1, 'fields' => 'ids']) as $room) {
        $count += max(1, (int) get_post_meta($room, '_diib_inventory', true));
    }
    return $count;
}

/** Otelin bilinen, doğrulanmış özellikleri: yapısal veriye eklenir. */
function diib_hotel_facts() {
    $facts = [
        'numberOfRooms' => diib_room_count() ?: null,
        'hasMap' => diib_maps_url() ?: null,
        'sameAs' => array_values(array_filter(array_merge([diib_maps_url(), diib_instagram()], array_values(diib_listings())))),
        'image' => diib_asset('hero-konak.jpg'),
        'priceRange' => diib_price_range(),
        'amenityFeature' => [
            // Rank Math boolean false'u boş metne çeviriyor; schema.org metin karşılığı kullanılır.
            ['@type' => 'LocationFeatureSpecification', 'name' => 'Breakfast', 'value' => 'False'],
            ['@type' => 'LocationFeatureSpecification', 'name' => 'Airport shuttle', 'value' => 'False'],
            ['@type' => 'LocationFeatureSpecification', 'name' => 'Air conditioning', 'value' => 'True'],
            ['@type' => 'LocationFeatureSpecification', 'name' => 'Private bathroom in every room', 'value' => 'True'],
        ],
    ];
    foreach (['checkinTime' => diib_checkin(), 'checkoutTime' => diib_checkout()] as $key => $time) {
        if (preg_match('/^\d{2}:\d{2}$/', $time)) {
            $facts[$key] = $time . ':00';
        }
    }
    return array_filter($facts);
}

/**
 * Rank Math'in otel kaydını tamamlar: ülke kodu, oda sayısı, harita, olanaklar.
 * Ana sayfada sayfaya eklenen "admin" yazarlı makale işaretlemesini kaldırır.
 */
add_filter('rank_math/json_ld', function ($data) {
    foreach ($data as $key => &$entity) {
        if (!is_array($entity)) {
            continue;
        }
        if (isset($entity['address']['addressCountry'])) {
            $entity['address']['addressCountry'] = 'TR';
        }
        $types = (array) ($entity['@type'] ?? []);
        if (in_array('Hotel', $types, true)) {
            $entity = array_merge($entity, diib_hotel_facts());
            unset($entity['openingHours']);
        }
        $is_author = in_array('Person', $types, true) && false !== strpos((string) ($entity['@id'] ?? ''), '/author/');
        if (is_front_page() && (array_intersect($types, ['Article', 'BlogPosting']) || $is_author)) {
            unset($data[$key]);
            continue;
        }
        // Yazılarda yazar "admin" yerine otelin kendisi; yazar sayfası zaten noindex.
        if ($is_author) {
            unset($data[$key]);
            continue;
        }
        if (array_intersect($types, ['Article', 'BlogPosting'])) {
            $entity['author'] = ['@id' => diib_hotel_id()];
            $entity['publisher'] = ['@id' => diib_hotel_id()];
        }
    }
    unset($entity);
    // Şeması olmayan sayfalara (ör. Balıklıgöl yakını otel, SSS) en azından WebPage + otel bağlantısı.
    if (is_singular('page') && !is_front_page()) {
        $has_page = false;
        foreach ($data as $entity) {
            if (is_array($entity) && array_intersect((array) ($entity['@type'] ?? []), ['WebPage', 'AboutPage', 'ContactPage', 'FAQPage', 'CollectionPage'])) {
                $has_page = true;
            }
        }
        if (!$has_page) {
            $data['diibWebPage'] = [
                '@type' => 'WebPage',
                '@id' => get_permalink() . '#webpage',
                'url' => get_permalink(),
                'name' => wp_strip_all_tags(get_the_title()),
                'inLanguage' => str_replace('_', '-', determine_locale()),
                'dateModified' => get_the_modified_date('c'),
                'about' => ['@id' => diib_hotel_id()],
                'isPartOf' => ['@id' => home_url('/#website')],
            ];
        }
    }
    return $data;
}, 99);

function diib_hotel_schema() {
    $schema = [
        '@type' => 'Hotel',
        '@id' => diib_hotel_id(),
        'name' => 'Diib House Otel',
        'url' => home_url('/'),
        'telephone' => diib_phone(),
        'email' => diib_email(),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Yusufpaşa, 926. Sk. No: 32',
            'addressLocality' => 'Eyyübiye',
            'addressRegion' => 'Şanlıurfa',
            'postalCode' => '63200',
            'addressCountry' => 'TR',
        ],
    ];
    return array_merge($schema, diib_hotel_facts());
}

function diib_room_schema($id) {
    $schema = [
        '@type' => 'HotelRoom',
        'name' => get_the_title($id),
        'url' => get_permalink($id),
        'description' => wp_strip_all_tags(get_the_excerpt($id)),
        'containedInPlace' => ['@id' => diib_hotel_id()],
    ];
    $price = diib_room_from_price($id);
    if ($price) {
        $schema['offers'] = ['@type' => 'Offer', 'price' => $price, 'priceCurrency' => 'TRY', 'url' => get_permalink($id),
            'priceSpecification' => ['@type' => 'UnitPriceSpecification', 'price' => $price, 'priceCurrency' => 'TRY', 'unitCode' => 'DAY', 'referenceQuantity' => ['@type' => 'QuantitativeValue', 'value' => 1, 'unitCode' => 'DAY']]];
    }
    $capacity = diib_room_capacity_value($id);
    if ($capacity) {
        $schema['occupancy'] = ['@type' => 'QuantitativeValue', 'maxValue' => $capacity];
    }
    $bed = trim((string) get_post_meta($id, '_diib_bed', true));
    if ($bed) {
        $schema['bed'] = $bed;
    }
    $size = (int) get_post_meta($id, '_diib_size', true);
    if ($size) {
        $schema['floorSize'] = ['@type' => 'QuantitativeValue', 'value' => $size, 'unitCode' => 'MTK'];
    }
    foreach (diib_room_amenities($id) as $amenity) {
        $schema['amenityFeature'][] = ['@type' => 'LocationFeatureSpecification', 'name' => $amenity, 'value' => true];
    }
    if (has_post_thumbnail($id)) {
        $schema['image'] = get_the_post_thumbnail_url($id, 'large');
    }
    return $schema;
}

add_action('wp_head', function () {
    if (!apply_filters('diib_schema', true)) {
        return;
    }
    $graph = [];
    if (is_front_page() && !diib_rank_math_hotel()) {
        $graph[] = diib_hotel_schema();
    }
    if (is_singular('diib_room')) {
        $graph[] = diib_room_schema(get_queried_object_id());
    }
    if ($graph) {
        echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
    }
}, 30);
