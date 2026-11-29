<?php
defined('ABSPATH') || exit;

/**
 * Yapısal veri (JSON-LD): ana sayfada Hotel, oda sayfalarında HotelRoom.
 * Rank Math yerel işletme türü zaten "Hotel" ise ana sayfada ikinci bir Hotel basılmaz.
 * Kapatmak için: add_filter('diib_schema', '__return_false');
 */
function diib_hotel_id() {
    return home_url('/#hotel');
}

function diib_hotel_schema() {
    $schema = [
        '@type' => 'Hotel',
        '@id' => diib_hotel_id(),
        'name' => 'Diib House',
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
        'numberOfRooms' => 0,
    ];
    $rooms = get_posts(['post_type' => 'diib_room', 'posts_per_page' => -1, 'fields' => 'ids']);
    foreach ($rooms as $room) {
        $schema['numberOfRooms'] += max(1, (int) get_post_meta($room, '_diib_inventory', true));
    }
    if (!$schema['numberOfRooms']) {
        unset($schema['numberOfRooms']);
    }
    $image = (int) get_theme_mod('diib_hero_image');
    $schema['image'] = $image ? wp_get_attachment_image_url($image, 'full') : diib_asset('courtyard.jpg');
    if (diib_instagram()) {
        $schema['sameAs'] = [diib_instagram()];
    }
    return $schema;
}

function diib_room_schema($id) {
    $schema = [
        '@type' => 'HotelRoom',
        'name' => get_the_title($id),
        'url' => get_permalink($id),
        'description' => wp_strip_all_tags(get_the_excerpt($id)),
        'containedInPlace' => ['@id' => diib_hotel_id()],
    ];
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
    $titles = (array) get_option('rank-math-options-titles', []);
    $rank_math_hotel = defined('RANK_MATH_VERSION') && 'Hotel' === ($titles['local_business_type'] ?? '');
    if (is_front_page() && !$rank_math_hotel) {
        $graph[] = diib_hotel_schema();
    }
    if (is_singular('diib_room')) {
        $graph[] = diib_room_schema(get_queried_object_id());
    }
    if ($graph) {
        echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "</script>\n";
    }
}, 30);
