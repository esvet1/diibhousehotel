<?php
defined('ABSPATH') || exit;

/**
 * HMS başlangıç fiyatları.
 *
 * Günde bir kez (İstanbul saatiyle 12:00) HMS rezervasyon sayfasının yapay zekâ ajanları için
 * açtığı WebMCP arayüzünden önümüzdeki 7 gecenin fiyatı alınır; her oda için en düşük gecelik
 * fiyat kaydedilir. Ziyaretçi sayfası HMS'ye hiç istek göndermez: fiyat kayıttan okunur ve
 * sayfanın kaynağına (ve yapısal veriye) yazılır.
 *
 * Bir oda bu 7 gecenin hiçbirinde müsait değilse önceki kayıtlı fiyatı korunur. 7 günden eski
 * fiyat gösterilmez; o durumda panelde elle girilen fiyat, o da yoksa "Fiyat için sorun" görünür.
 */

const DIIB_HMS_URL = 'https://diib-house-hotel.hmshotel.net/api/webmcp/availability';
const DIIB_HMS_OPTION = 'diib_hms_rates';
const DIIB_HMS_EVENT = 'diib_hms_rates_refresh';

/** Sitedeki oda -> HMS oda numarası. */
function diib_hms_room_map() {
    return [
        'standart-oda' => 15015,     // Standart (2 kişilik)
        'uc-kisilik-oda' => 15016,   // 3 kişilik
        'aile-odasi' => 15016,       // 3 kişilik
        'genis-aile-odasi' => 18008, // 5 kişilik
        'hamamli-tas-oda' => 17604,  // Hamamlı Oda
    ];
}

function diib_hms_room_id($id = 0) {
    return diib_hms_room_map()[get_post_field('post_name', diib_source_room_id($id ?: get_the_ID()))] ?? 0;
}

/** Bir gecelik sorgu: [HMS oda no => gecelik fiyat] ya da hata halinde null. */
function diib_hms_fetch_night(DateTimeImmutable $night) {
    $stay = [
        'checkIn' => $night->format('Y-m-d'),
        'checkOut' => $night->modify('+1 day')->format('Y-m-d'),
        'adults' => 2,
        'children' => 0,
        'childrenAges' => [],
    ];
    $response = wp_remote_post(DIIB_HMS_URL, [
        'timeout' => 10,
        'redirection' => 0,
        'limit_response_size' => 131072,
        'headers' => ['Accept' => 'application/json', 'Content-Type' => 'application/json'],
        'body' => wp_json_encode($stay),
    ]);
    if (is_wp_error($response) || 200 !== wp_remote_retrieve_response_code($response)) {
        return null;
    }
    $data = json_decode(wp_remote_retrieve_body($response), true);
    if (!is_array($data) || 'TRY' !== ($data['currency'] ?? '') || !is_array($data['rooms'] ?? null)
        || ($data['search']['checkIn'] ?? '') !== $stay['checkIn']) {
        return null;
    }
    $prices = [];
    foreach ($data['rooms'] as $room) {
        $price = $room['totalPrice'] ?? null;
        if (!empty($room['available']) && !empty($room['roomId']) && is_numeric($price) && $price > 0) {
            $prices[(int) $room['roomId']] = (float) $price;
        }
    }
    return $prices;
}

/** Önümüzdeki 7 gecenin en düşük fiyatlarını kaydeder. Cron ile günde bir kez çalışır. */
function diib_hms_refresh_rates() {
    $saved = get_option(DIIB_HMS_OPTION, []);
    $saved = is_array($saved) ? $saved : [];
    $today = new DateTimeImmutable('today', new DateTimeZone('Europe/Istanbul'));
    $lowest = [];
    $answered = 0;
    for ($i = 0; $i < 7; $i++) {
        $prices = diib_hms_fetch_night($today->modify("+$i day"));
        if (null === $prices) {
            continue;
        }
        $answered++;
        foreach ($prices as $room => $price) {
            $lowest[$room] = isset($lowest[$room]) ? min($lowest[$room], $price) : $price;
        }
    }
    foreach ($lowest as $room => $price) {
        $saved[$room] = ['price' => (int) round($price), 'time' => time()];
    }
    update_option(DIIB_HMS_OPTION, $saved, false);
    update_option('diib_hms_rates_last_run', ['time' => time(), 'answered' => $answered], false);
}
add_action(DIIB_HMS_EVENT, 'diib_hms_refresh_rates');

/** Günlük görevi İstanbul saatiyle 12:00'ye kurar (WordPress zamanlayıcısı ilk ziyarette çalıştırır). */
function diib_hms_schedule() {
    if (wp_next_scheduled(DIIB_HMS_EVENT)) {
        return;
    }
    $zone = new DateTimeZone('Europe/Istanbul');
    $noon = new DateTimeImmutable('today 12:00', $zone);
    if ($noon->getTimestamp() <= time()) {
        $noon = $noon->modify('+1 day');
    }
    wp_schedule_event($noon->getTimestamp(), 'daily', DIIB_HMS_EVENT);
}
add_action('init', 'diib_hms_schedule');

add_action('switch_theme', function () {
    wp_clear_scheduled_hook(DIIB_HMS_EVENT);
});

/** Hiç fiyat kaydı yoksa (ilk kurulum) bir kerelik arka plan güncellemesi. */
add_action('init', function () {
    if (!get_option('diib_hms_rates_last_run') && !wp_next_scheduled(DIIB_HMS_EVENT . '_once')) {
        wp_schedule_single_event(time() + 30, DIIB_HMS_EVENT . '_once');
    }
});
add_action(DIIB_HMS_EVENT . '_once', 'diib_hms_refresh_rates');

/** Oda için gösterilecek başlangıç fiyatı (TL) ya da 0. 7 günden eski HMS fiyatı kullanılmaz. */
function diib_room_from_price($id = 0) {
    $id = $id ?: get_the_ID();
    $room = diib_hms_room_id($id);
    $saved = get_option(DIIB_HMS_OPTION, []);
    if ($room && !empty($saved[$room]['price']) && time() - (int) $saved[$room]['time'] < 7 * DAY_IN_SECONDS) {
        return (int) $saved[$room]['price'];
    }
    return (int) get_post_meta($id, '_diib_price', true);
}

/** Paneldeki odalar listesinde HMS fiyatının ne zaman alındığı görünsün. */
add_action('admin_notices', function () {
    $screen = get_current_screen();
    if (!$screen || 'edit-diib_room' !== $screen->id) {
        return;
    }
    $run = get_option('diib_hms_rates_last_run');
    $next = wp_next_scheduled(DIIB_HMS_EVENT);
    $text = $run
        ? sprintf(__('HMS başlangıç fiyatları en son %1$s tarihinde alındı (%2$d/7 gece yanıt verdi).', 'diib-house'), wp_date('j F Y H:i', $run['time']), (int) $run['answered'])
        : __('HMS başlangıç fiyatları henüz alınmadı.', 'diib-house');
    if ($next) {
        $text .= ' ' . sprintf(__('Sonraki güncelleme: %s.', 'diib-house'), wp_date('j F H:i', $next));
    }
    echo '<div class="notice notice-info"><p>' . esc_html($text) . '</p></div>';
});
