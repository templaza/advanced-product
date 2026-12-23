<?php

use Advanced_Product\AP_Functions;

defined('ADVANCED_PRODUCT') or exit();

$options    = array();

$ap_video = get_field('ap_video', get_the_ID());
if(!empty($ap_video)){
?>
<div class="vehicle_video">
    <?php if(wp_oembed_get( $ap_video )) : ?>
        <?php echo wp_oembed_get($ap_video); ?>
    <?php else :
        // Allow manual video embed markup but strip scripts / event handlers.
        $ap_video_allowed_html = array(
            'iframe' => array(
                'src' => true, 'width' => true, 'height' => true, 'title' => true,
                'frameborder' => true, 'allow' => true, 'allowfullscreen' => true,
                'loading' => true, 'referrerpolicy' => true, 'style' => true, 'class' => true,
            ),
            'video'  => array(
                'src' => true, 'width' => true, 'height' => true, 'controls' => true,
                'autoplay' => true, 'loop' => true, 'muted' => true, 'poster' => true,
                'preload' => true, 'playsinline' => true, 'style' => true, 'class' => true,
            ),
            'source' => array( 'src' => true, 'type' => true ),
            'a'      => array( 'href' => true, 'title' => true, 'target' => true, 'rel' => true, 'class' => true ),
            'br'     => array(),
        );
        ?>
        <?php echo wp_kses( $ap_video, $ap_video_allowed_html ); ?>
    <?php endif; ?>
</div>
<?php } ?>