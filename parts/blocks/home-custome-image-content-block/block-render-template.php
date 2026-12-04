<?php
/**
 * @var array $block The block settings and attributes.
 * @var string $content The block inner HTML (empty).
 * @var bool $is_preview True during AJAX preview.
 * @var int|string $post_id The post ID this block is saved to.
 */

// TODO Change block CSS class `acf-custom-block` to yours for further styling
//
$block_title = get_field('block_title');
$logo_title = get_field('logo_title');
$left_logo = get_field('left_logo');
$right_logo = get_field('right_logo');
$standard_process_content = get_field('standard_process_content');
$learn_more_about = get_field('learn_more_about');
$standard_gallery = get_field('standard_gallery');
?>
<section <?php echo starter_block_attributes( 'acf-custom-standard-process', $block ); ?>>
    <div class="top-section">
        <div class="standard-process-content-block">
            <?php if ($block_title): ?><h2><?php echo $block_title;?></h2><?php endif; ?>
            <?php if ($left_logo || $right_logo) :
                // Logos render ~36px tall, max 40% of a ~475px column. Raster logos get the
                // 'medium' (300px) file + srcset; SVGs have no sizes, so they stay as-is.
                $render_logo = function ( $logo, $class = '' ) {
                    if ( empty( $logo ) ) {
                        return '';
                    }
                    if ( 'image/svg+xml' === ( $logo['mime_type'] ?? '' ) ) {
                        return '<img' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . ' alt="' . esc_attr( $logo['alt'] ) . '" src="' . esc_url( $logo['url'] ) . '">';
                    }
                    return wp_get_attachment_image( $logo['ID'], 'medium', false, [
                        'class'    => $class,
                        'loading'  => 'lazy',
                        'decoding' => 'async',
                        'sizes'    => '200px',
                    ] );
                };
                ?>
                <div class="standard-process-logos">
                    <?php echo $render_logo( $left_logo ); ?>
                    <?php if ($right_logo): display_svg(get_template_directory_uri().'/assets/images/symbol-&.svg', 'arrow-button'); endif; ?>
<!--                    --><?php //if ($right_logo): display_svg($right_logo['url'], 'right-logo', 'hd_full'); endif; ?>
                    <?php echo $render_logo( $right_logo, 'right-logo' ); ?>
                </div>
            <?php endif; ?>
            <?php echo $standard_process_content; ?>
            <?php if ($learn_more_about): ?>
            <div class="load-more-wrap">
                <a target="<?php echo $learn_more_about['target']; ?>" href="<?php echo $learn_more_about['url']; ?>"><?php echo $learn_more_about['title']; display_svg(get_template_directory_uri().'/assets/images/arrow-button.svg', 'arrow-button')?></a>
            </div>
            <?php endif; ?>
        </div>
        <?php if ($standard_gallery):
            // Sized files instead of the full originals: 1024px for the main/single image
            // (505px / 750px wide on desktop), 768px for the two group images.
            //
            // Plain <img> on purpose, NO srcset/sizes. With srcset the browser takes the
            // image's natural width from `sizes` (WP adds sizes="auto" to lazy images), and
            // this flex layout relies on the natural file width to stop .gallery-main from
            // shrinking below 505px. With srcset it collapses (tractor squashed, group stretched).
            $gallery_img = function ( $image, $size, $class = '' ) {
                if ( empty( $image['ID'] ) ) {
                    return '';
                }
                $src = wp_get_attachment_image_src( $image['ID'], $size );
                if ( ! $src ) {
                    return '';
                }
                return '<img width="' . (int) $src[1] . '" height="' . (int) $src[2] . '"'
                    . ' src="' . esc_url( $src[0] ) . '"'
                    . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' )
                    . ' alt="' . esc_attr( $image['alt'] ) . '"'
                    . ' loading="lazy" decoding="async">';
            };
            ?>
            <?php if (count($standard_gallery) === 1): ?>
                <div class="standard-process-gallery">
                    <?php echo $gallery_img( $standard_gallery[0], 'large', 'gallery-single-image' ); ?>
                </div>
            <?php else: ?>
                <div class="standard-process-gallery">
                    <?php echo $gallery_img( $standard_gallery[0], 'large', 'gallery-main' ); ?>
                    <div class="gallery-group">
                        <?php echo $gallery_img( $standard_gallery[1] ?? [], 'medium_large' ); ?>
                        <?php echo $gallery_img( $standard_gallery[2] ?? [], 'medium_large' ); ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
        <?php if ($logo_title): ?><h2 class="logos-section-title"><?php echo $logo_title;?></h2> <?php endif; ?>
        <?php if( have_rows('logos_list') ): ?>
            <div class="logos-section desktop-logo">
                <?php while( have_rows('logos_list') ): the_row();
                    $image = get_sub_field('logo_image');
                    $title = get_sub_field('logo_title');
                    ?>
                    <div class="logo-item">
                        <?php display_svg($image, 'logo-image'); ?>
                        <span><?php echo $title ?></span>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>

    <?php if( have_rows('logos_mobile_list') ): ?>
            <div class="logos-section mobile-logo">
                <?php while( have_rows('logos_mobile_list') ): the_row();
                    $image = get_sub_field('logo_image');
                    $title = get_sub_field('logo_title');
                    ?>
                    <div class="logo-item">
                        <?php display_svg($image, 'logo-image'); ?>
                        <span><?php echo $title ?></span>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php endif; ?>
</section>