<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e('İçeriğe geç', 'diib-house'); ?></a>
<header class="masthead">
    <div class="shell masthead-inner">
        <?php diib_brand(); ?>
        <button class="menu-toggle" type="button" aria-controls="site-menu" aria-expanded="false" data-menu-toggle><?php esc_html_e('Menü', 'diib-house'); ?></button>
        <nav class="site-menu" id="site-menu" aria-label="<?php esc_attr_e('Ana menü', 'diib-house'); ?>">
            <?php if (has_nav_menu('diib-main')) : ?>
                <?php wp_nav_menu(['theme_location' => 'diib-main', 'container' => false, 'depth' => 1]); ?>
            <?php else : ?>
                <a href="<?php echo esc_url(diib_rooms_url()); ?>"><?php esc_html_e('Odalar', 'diib-house'); ?></a>
                <?php if (diib_house_url()) : ?><a href="<?php echo esc_url(diib_house_url()); ?>"><?php echo esc_html(diib_house_label()); ?></a><?php endif; ?>
                <?php if (diib_guide_url()) : ?>
                    <a href="<?php echo esc_url(diib_guide_url()); ?>"><?php esc_html_e('Şanlıurfa rehberi', 'diib-house'); ?></a>
                <?php endif; ?>
                <?php if (function_exists('diib_faq_url') && diib_faq_url()) : ?><a href="<?php echo esc_url(diib_faq_url()); ?>"><?php esc_html_e('SSS', 'diib-house'); ?></a><?php endif; ?>
                <a href="<?php echo esc_url(diib_contact_url()); ?>"><?php esc_html_e('İletişim', 'diib-house'); ?></a>
            <?php endif; ?>
            <?php diib_language_link(); ?>
        </nav>
        <?php diib_booking_link(esc_html__('Rezervasyon talebi', 'diib-house'), 'button desktop-book'); ?>
    </div>
</header>
<main id="main">
