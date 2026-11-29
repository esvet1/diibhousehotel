<?php get_header(); ?>
<?php while (have_posts()) : the_post(); ?>
    <article class="shell section">
        <h1 class="page-title"><?php the_title(); ?></h1>
        <?php if (is_page('konak') && !has_post_thumbnail()) : ?>
            <img class="page-photo" src="<?php echo esc_url(diib_asset('courtyard.jpg')); ?>" alt="<?php esc_attr_e('Diib House avlusu', 'diib-house'); ?>">
        <?php elseif (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('large', ['class' => 'page-photo']); ?>
        <?php endif; ?>
        <div class="prose"><?php the_content(); ?></div>
        <?php $house_gallery = get_post_meta(get_the_ID(), '_diib_house_gallery', true); ?>
        <?php if (is_array($house_gallery) && $house_gallery) : ?>
            <div class="konak-gallery grid">
                <?php foreach (wp_parse_id_list($house_gallery) as $image_id) : ?>
                    <?php echo wp_get_attachment_image($image_id, 'large', false, ['loading' => 'lazy']); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?php if (is_page('iletisim')) : ?>
            <div class="contact-links flex">
                <a class="button" href="<?php echo esc_url(diib_booking()); ?>"><?php esc_html_e('WhatsApp ile ulaşın', 'diib-house'); ?></a>
                <a class="text-link" href="https://www.google.com/maps/search/?api=1&amp;query=37.1540366%2C38.7893153"><?php esc_html_e('Yol tarifi', 'diib-house'); ?> ↗</a>
                <a class="text-link" href="tel:+905052296263"><?php esc_html_e('Oteli arayın', 'diib-house'); ?></a>
            </div>
        <?php endif; ?>
    </article>
<?php endwhile; ?>
<?php get_footer(); ?>
