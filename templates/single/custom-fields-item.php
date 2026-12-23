<?php

defined('ADVANCED_PRODUCT') or exit();

use Advanced_Product\AP_Functions;
use Advanced_Product\Helper\AP_Custom_Field_Helper;

$field  = isset($args['field'])?$args['field']:'';

if (!empty($field) && ($acf_f = AP_Custom_Field_Helper::get_custom_field_option_by_id($field -> ID))) {

    $product_id  = isset($args['product_id'])?$args['product_id']:'';

    $f_value    = get_field($acf_f['name'], $product_id);
    if(!empty($f_value)){
        $f_icon         = isset($acf_f['icon'])?$acf_f['icon']:'';
        $show_icon      = get_field('ap_show_custom_field_icon', 'option');
        $f_icon_image   = isset($acf_f['icon_image']) && !empty($acf_f['icon_image'])?$acf_f['icon_image']:'';
    ?>
    <div class="uk-grid-small" data-uk-grid>
        <div class="uk-width-expand" data-uk-leader><?php
            if( !empty($f_icon) && $show_icon){
                if($f_icon['type'] == 'uikit-icon'){
                    ?>
                    <i data-uk-icon="icon:<?php echo esc_attr($f_icon['icon']); ?>;"></i>
                    <?php
                }else if((empty($f_icon['type']) || empty($f_icon['icon'])) && !empty($f_icon_image)){
                    echo wp_get_attachment_image($f_icon_image, 'thumbnail', '',
                        array('data-uk-svg' => ''));
                }else{
                    ?>
                    <i class="<?php echo esc_attr($f_icon['icon']); ?>"></i>
                    <?php
                }
            }
            ?><?php echo esc_html($acf_f['label']); ?></div>
        <div>
            <?php
            $html   = apply_filters('advanced-product/field/value_html/type='.$acf_f['type'], '', $f_value, $acf_f, $field);
            if(!empty($html)){
                echo $html;
            }else{
                if($acf_f['type'] == 'file'){
                    $file_url   = '';
                    if(is_array($f_value)){
                        $file_url   = $f_value['url'];
                    }elseif(is_numeric($f_value)){
                        $file_url   = wp_get_attachment_url($f_value);
                    }else{
                        $file_url   = $f_value;
                    }
                    ?>
                    <a href="<?php echo esc_attr($file_url); ?>" download><?php
                        echo esc_html__('Download', 'advanced-product')?></a>
                    <?php
                }else{
                    echo \the_field($acf_f['name'], $product_id);
                }
            } ?>
        </div>
    </div>
    <?php
    }
} ?>