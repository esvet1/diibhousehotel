<?php get_header(); ?>
<section class="shell section">
    <header class="section-heading"><h1><?php esc_html_e('Odalar ve fiyatlar', 'diib-house'); ?></h1></header>
    <?php get_template_part('room-list', null, ['layout' => 'grid', 'eager' => true]); ?>
</section>
<?php get_footer(); ?>
