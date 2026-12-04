<?php
/**
 * @var array $block The block settings and attributes.
 * @var string $content The block inner HTML (empty).
 * @var bool $is_preview True during AJAX preview.
 * @var int|string $post_id The post ID this block is saved to.
 */

// TODO Change block CSS class `acf-custom-block` to yours for further styling
//

$courses_query = get_field('courses_list');
?>
<?php if( $courses_query ): ?>
    <section <?php echo starter_block_attributes( 'acf-custom-courses-slider', $block ); ?>>
        <?php foreach ($courses_query as $course ) :
            $image = $course['course_image'];
            $title = $course['course_title'];
            $description = $course['course_description'];
            $link = $course['course_link'];
            ?>
        <<?php if ($link): echo 'a href="' .$link.'"' ; else: echo 'div '; endif; ?>class="courses-slider-wrap">
            <?php
            // Sized file + srcset instead of the full original. sizes mirrors the slick
            // breakpoints in global.js: 4 slides > 1200, 3 > 836, 2 > 440, else 1.
            if ( ! empty( $image['ID'] ) ) {
                echo wp_get_attachment_image( $image['ID'], 'medium_large', false, [
                    'loading'  => 'lazy',
                    'decoding' => 'async',
                    'sizes'    => '(min-width: 1201px) 25vw, (min-width: 837px) 33vw, (min-width: 441px) 50vw, 100vw',
                ] );
            }
            ?>
            <div class="overlay">
                <h3><?php echo $title?></h3>
                <p><?php echo $description?></p>
            </div>
            <?php if ($link): echo '</a>' ; else: echo '</div>'; endif; ?>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
<?php

