<?php
$diib_icons = [
    'home' => '<path d="M3 10.5 12 3l9 7.5V21h-6v-6H9v6H3z"/>',
    'rooms' => '<path d="M3 18v-7a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v7M3 14h18M3 18v2M21 18v2M7 8V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v2"/>',
    'explore' => '<circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/>',
    'book' => '<path d="M5 4h14v17H5zM5 9h14M9 2v4M15 2v4"/>',
    'contact' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
];
$diib_icon = function ($name) use ($diib_icons) {
    return '<svg aria-hidden="true" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" stroke-linecap="round">' . $diib_icons[$name] . '</svg>';
};
$diib_guide = diib_guide_url();
?>
</main>
<footer class="footer">
    <div class="shell footer-inner">
        <div class="footer-brand"><img src="<?php echo esc_url(diib_asset('logo-mark.webp')); ?>" srcset="<?php echo esc_url(diib_asset('logo-mark.webp')); ?> 160w, <?php echo esc_url(diib_asset('logo-mark@2x.webp')); ?> 320w" sizes="96px" alt="" width="160" height="98" loading="lazy" decoding="async"><p>Diib House<br><span><?php esc_html_e('Urfa’nın kalbinde, tarihin içinde.', 'diib-house'); ?></span></p></div>
        <address><?php esc_html_e('Yusufpaşa, 926. Sk. No: 32', 'diib-house'); ?><br><?php esc_html_e('63200 Eyyübiye / Şanlıurfa', 'diib-house'); ?></address>
        <div class="footer-links">
            <a href="tel:<?php echo esc_attr(preg_replace('/[^\d+]/', '', diib_phone())); ?>"><?php echo esc_html(diib_phone()); ?></a>
            <a href="mailto:<?php echo esc_attr(diib_email_to()); ?>"><?php echo esc_html(diib_email()); ?></a>
            <?php if (diib_instagram()) : ?><a href="<?php echo esc_url(diib_instagram()); ?>">Instagram</a><?php endif; ?>
            <?php if ($diib_guide) : ?><a href="<?php echo esc_url($diib_guide); ?>"><?php esc_html_e('Şanlıurfa rehberi', 'diib-house'); ?></a><?php endif; ?>
        </div>
        <?php
        $diib_stay = [
            'balikligol-yakini-otel' => __('Balıklıgöl yakını otel', 'diib-house'),
            'sanliurfa-hamamli-otel' => __('Hamamlı oda', 'diib-house'),
            'sanliurfa-aile-oteli' => __('Aile odaları', 'diib-house'),
            'sikca-sorulan-sorular' => __('Sıkça sorulan sorular', 'diib-house'),
        ];
        ?>
        <nav class="footer-links" aria-label="<?php esc_attr_e('Konaklama', 'diib-house'); ?>">
            <?php foreach ($diib_stay as $diib_slug => $diib_label) : $diib_url = diib_page_url($diib_slug); if ($diib_url) : ?><a href="<?php echo esc_url($diib_url); ?>"><?php echo esc_html($diib_label); ?></a><?php endif; endforeach; ?>
        </nav>
    </div>
    <?php
    $diib_legal = [
        'mesafeli-satis-sozlesmesi' => __('Mesafeli satış sözleşmesi', 'diib-house'),
        'iptal-ve-iade-kosullari' => __('İptal ve iade koşulları', 'diib-house'),
        'kvkk-aydinlatma-metni' => __('KVKK aydınlatma metni', 'diib-house'),
    ];
    ?>
    <nav class="shell footer-legal" aria-label="<?php esc_attr_e('Yasal bilgiler', 'diib-house'); ?>">
        <?php foreach ($diib_legal as $diib_slug => $diib_label) : $diib_url = diib_page_url($diib_slug); if ($diib_url) : ?><a href="<?php echo esc_url($diib_url); ?>"><?php echo esc_html($diib_label); ?></a><?php endif; endforeach; ?>
    </nav>
</footer>
<nav class="mobile-nav" aria-label="<?php esc_attr_e('Hızlı menü', 'diib-house'); ?>">
    <a href="<?php echo esc_url(home_url('/')); ?>" <?php if (is_front_page()) echo 'aria-current="page"'; ?>><?php echo $diib_icon('home'); esc_html_e('Ana sayfa', 'diib-house'); ?></a>
    <a href="<?php echo esc_url(diib_rooms_url()); ?>" <?php if (is_post_type_archive('diib_room') || is_singular('diib_room')) echo 'aria-current="page"'; ?>><?php echo $diib_icon('rooms'); esc_html_e('Odalar', 'diib-house'); ?></a>
    <?php if ($diib_guide) : ?>
        <a href="<?php echo esc_url($diib_guide); ?>" <?php if (is_home() || is_singular('post')) echo 'aria-current="page"'; ?>><?php echo $diib_icon('explore'); esc_html_e('Keşfet', 'diib-house'); ?></a>
    <?php endif; ?>
    <?php diib_booking_link($diib_icon('book') . esc_html__('Rezervasyon', 'diib-house'), 'mobile-book'); ?>
    <a href="<?php echo esc_url(diib_contact_url()); ?>" <?php if (is_page('iletisim')) echo 'aria-current="page"'; ?>><?php echo $diib_icon('contact'); esc_html_e('İletişim', 'diib-house'); ?></a>
</nav>
<?php get_template_part('booking-dialog'); ?>
<?php wp_footer(); ?>
</body>
</html>
