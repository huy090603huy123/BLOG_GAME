<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */
namespace radiustheme\gamxo\Customizer\Settings;

use radiustheme\gamxo\Customizer\GamxoTheme_Customizer;
use radiustheme\gamxo\Customizer\Controls\Customizer_Switch_Control;
use radiustheme\gamxo\Customizer\Controls\Customizer_Footer_Control;
use radiustheme\gamxo\Customizer\Controls\Customizer_Image_Radio_Control;
use WP_Customize_Media_Control;
use WP_Customize_Color_Control;

/**
 * Adds the individual sections, settings, and controls to the theme customizer
 */
class GamxoTheme_Footer_Settings extends GamxoTheme_Customizer {

    public function __construct() {
        parent::instance();
        $this->populated_default_data();
        // Add Controls
        add_action( 'customize_register', array( $this, 'register_footer_controls' ) );
    }

    public function register_footer_controls( $wp_customize ) {

        // Footer One Widget        
        $wp_customize->add_setting( 'f1_widget_area',
            array(
                'default' => $this->defaults['f1_widget_area'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f1_widget_area',
            array(
                'label' => __( 'Select Total Widget Area', 'gamxo' ),
                'section' => 'footer_layout_1',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                ),
            )
        );
        $wp_customize->add_setting( 'f1_wc1',
            array(
                'default' => $this->defaults['f1_wc1'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f1_wc1',
            array(
                'label' => __( 'Widget Width( Bootstrap Grid )', 'gamxo' ),
                'section' => 'footer_layout_1',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                    '5' => esc_html__( '5', 'gamxo' ),
                    '6' => esc_html__( '6', 'gamxo' ),
                    '7' => esc_html__( '7', 'gamxo' ),
                    '8' => esc_html__( '8', 'gamxo' ),
                    '9' => esc_html__( '9', 'gamxo' ),
                    '10' => esc_html__( '10', 'gamxo' ),
                    '11' => esc_html__( '11', 'gamxo' ),
                    '12' => esc_html__( '12', 'gamxo' ),
                ),
                'description' => 'Total Columns 12',
            )
        );
        $wp_customize->add_setting( 'f1_wc2',
            array(
                'default' => $this->defaults['f1_wc2'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f1_wc2',
            array(
                'label' => __( 'Widget Width( Bootstrap Grid )', 'gamxo' ),
                'section' => 'footer_layout_1',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                    '5' => esc_html__( '5', 'gamxo' ),
                    '6' => esc_html__( '6', 'gamxo' ),
                    '7' => esc_html__( '7', 'gamxo' ),
                    '8' => esc_html__( '8', 'gamxo' ),
                    '9' => esc_html__( '9', 'gamxo' ),
                    '10' => esc_html__( '10', 'gamxo' ),
                    '11' => esc_html__( '11', 'gamxo' ),
                    '12' => esc_html__( '12', 'gamxo' ),
                ),
                'description' => 'Total Columns 12',
            )
        );
        $wp_customize->add_setting( 'f1_wc3',
            array(
                'default' => $this->defaults['f1_wc3'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f1_wc3',
            array(
                'label' => __( 'Widget Width( Bootstrap Grid )', 'gamxo' ),
                'section' => 'footer_layout_1',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                    '5' => esc_html__( '5', 'gamxo' ),
                    '6' => esc_html__( '6', 'gamxo' ),
                    '7' => esc_html__( '7', 'gamxo' ),
                    '8' => esc_html__( '8', 'gamxo' ),
                    '9' => esc_html__( '9', 'gamxo' ),
                    '10' => esc_html__( '10', 'gamxo' ),
                    '11' => esc_html__( '11', 'gamxo' ),
                    '12' => esc_html__( '12', 'gamxo' ),
                ),
                'description' => 'Total Columns 12',
            )
        );
        $wp_customize->add_setting( 'f1_wc4',
            array(
                'default' => $this->defaults['f1_wc4'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f1_wc4',
            array(
                'label' => __( 'Widget Width( Bootstrap Grid )', 'gamxo' ),
                'section' => 'footer_layout_1',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                    '5' => esc_html__( '5', 'gamxo' ),
                    '6' => esc_html__( '6', 'gamxo' ),
                    '7' => esc_html__( '7', 'gamxo' ),
                    '8' => esc_html__( '8', 'gamxo' ),
                    '9' => esc_html__( '9', 'gamxo' ),
                    '10' => esc_html__( '10', 'gamxo' ),
                    '11' => esc_html__( '11', 'gamxo' ),
                    '12' => esc_html__( '12', 'gamxo' ),
                ),
                'description' => 'Total Columns 12',
            )
        );

        // Footer Two Widget        
        $wp_customize->add_setting( 'f2_widget_area',
            array(
                'default' => $this->defaults['f2_widget_area'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f2_widget_area',
            array(
                'label' => __( 'Select Total Widget Area', 'gamxo' ),
                'section' => 'footer_layout_2',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                ),
            )
        );
        $wp_customize->add_setting( 'f2_wc1',
            array(
                'default' => $this->defaults['f2_wc1'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f2_wc1',
            array(
                'label' => __( 'Widget Width( Bootstrap Grid )', 'gamxo' ),
                'section' => 'footer_layout_2',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                    '5' => esc_html__( '5', 'gamxo' ),
                    '6' => esc_html__( '6', 'gamxo' ),
                    '7' => esc_html__( '7', 'gamxo' ),
                    '8' => esc_html__( '8', 'gamxo' ),
                    '9' => esc_html__( '9', 'gamxo' ),
                    '10' => esc_html__( '10', 'gamxo' ),
                    '11' => esc_html__( '11', 'gamxo' ),
                    '12' => esc_html__( '12', 'gamxo' ),
                ),
                'description' => 'Total Columns 12',
            )
        );
        $wp_customize->add_setting( 'f2_wc2',
            array(
                'default' => $this->defaults['f2_wc2'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f2_wc2',
            array(
                'label' => __( 'Widget Width( Bootstrap Grid )', 'gamxo' ),
                'section' => 'footer_layout_2',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                    '5' => esc_html__( '5', 'gamxo' ),
                    '6' => esc_html__( '6', 'gamxo' ),
                    '7' => esc_html__( '7', 'gamxo' ),
                    '8' => esc_html__( '8', 'gamxo' ),
                    '9' => esc_html__( '9', 'gamxo' ),
                    '10' => esc_html__( '10', 'gamxo' ),
                    '11' => esc_html__( '11', 'gamxo' ),
                    '12' => esc_html__( '12', 'gamxo' ),
                ),
                'description' => 'Total Columns 12',
            )
        );
        $wp_customize->add_setting( 'f2_wc3',
            array(
                'default' => $this->defaults['f2_wc3'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f2_wc3',
            array(
                'label' => __( 'Widget Width( Bootstrap Grid )', 'gamxo' ),
                'section' => 'footer_layout_2',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                    '5' => esc_html__( '5', 'gamxo' ),
                    '6' => esc_html__( '6', 'gamxo' ),
                    '7' => esc_html__( '7', 'gamxo' ),
                    '8' => esc_html__( '8', 'gamxo' ),
                    '9' => esc_html__( '9', 'gamxo' ),
                    '10' => esc_html__( '10', 'gamxo' ),
                    '11' => esc_html__( '11', 'gamxo' ),
                    '12' => esc_html__( '12', 'gamxo' ),
                ),
                'description' => 'Total Columns 12',
            )
        );
        $wp_customize->add_setting( 'f2_wc4',
            array(
                'default' => $this->defaults['f2_wc4'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f2_wc4',
            array(
                'label' => __( 'Widget Width( Bootstrap Grid )', 'gamxo' ),
                'section' => 'footer_layout_2',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                    '5' => esc_html__( '5', 'gamxo' ),
                    '6' => esc_html__( '6', 'gamxo' ),
                    '7' => esc_html__( '7', 'gamxo' ),
                    '8' => esc_html__( '8', 'gamxo' ),
                    '9' => esc_html__( '9', 'gamxo' ),
                    '10' => esc_html__( '10', 'gamxo' ),
                    '11' => esc_html__( '11', 'gamxo' ),
                    '12' => esc_html__( '12', 'gamxo' ),
                ),
                'description' => 'Total Columns 12',
            )
        );
        // Footer Three Widget        
        $wp_customize->add_setting( 'f3_widget_area',
            array(
                'default' => $this->defaults['f3_widget_area'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f3_widget_area',
            array(
                'label' => __( 'Select Total Widget Area', 'gamxo' ),
                'section' => 'footer_layout_3',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                ),
            )
        );
        $wp_customize->add_setting( 'f3_wc1',
            array(
                'default' => $this->defaults['f3_wc1'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f3_wc1',
            array(
                'label' => __( 'Widget Width( Bootstrap Grid )', 'gamxo' ),
                'section' => 'footer_layout_3',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                    '5' => esc_html__( '5', 'gamxo' ),
                    '6' => esc_html__( '6', 'gamxo' ),
                    '7' => esc_html__( '7', 'gamxo' ),
                    '8' => esc_html__( '8', 'gamxo' ),
                    '9' => esc_html__( '9', 'gamxo' ),
                    '10' => esc_html__( '10', 'gamxo' ),
                    '11' => esc_html__( '11', 'gamxo' ),
                    '12' => esc_html__( '12', 'gamxo' ),
                ),
                'description' => 'Total Columns 12',
            )
        );
        $wp_customize->add_setting( 'f3_wc2',
            array(
                'default' => $this->defaults['f3_wc2'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f3_wc2',
            array(
                'label' => __( 'Widget Width( Bootstrap Grid )', 'gamxo' ),
                'section' => 'footer_layout_3',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                    '5' => esc_html__( '5', 'gamxo' ),
                    '6' => esc_html__( '6', 'gamxo' ),
                    '7' => esc_html__( '7', 'gamxo' ),
                    '8' => esc_html__( '8', 'gamxo' ),
                    '9' => esc_html__( '9', 'gamxo' ),
                    '10' => esc_html__( '10', 'gamxo' ),
                    '11' => esc_html__( '11', 'gamxo' ),
                    '12' => esc_html__( '12', 'gamxo' ),
                ),
                'description' => 'Total Columns 12',
            )
        );
        $wp_customize->add_setting( 'f3_wc3',
            array(
                'default' => $this->defaults['f3_wc3'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f3_wc3',
            array(
                'label' => __( 'Widget Width( Bootstrap Grid )', 'gamxo' ),
                'section' => 'footer_layout_3',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                    '5' => esc_html__( '5', 'gamxo' ),
                    '6' => esc_html__( '6', 'gamxo' ),
                    '7' => esc_html__( '7', 'gamxo' ),
                    '8' => esc_html__( '8', 'gamxo' ),
                    '9' => esc_html__( '9', 'gamxo' ),
                    '10' => esc_html__( '10', 'gamxo' ),
                    '11' => esc_html__( '11', 'gamxo' ),
                    '12' => esc_html__( '12', 'gamxo' ),
                ),
                'description' => 'Total Columns 12',
            )
        );
        $wp_customize->add_setting( 'f3_wc4',
            array(
                'default' => $this->defaults['f3_wc4'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'f3_wc4',
            array(
                'label' => __( 'Widget Width( Bootstrap Grid )', 'gamxo' ),
                'section' => 'footer_layout_3',
                'type' => 'select',
                'choices' => array(
                    '1' => esc_html__( '1', 'gamxo' ),
                    '2' => esc_html__( '2', 'gamxo' ),
                    '3' => esc_html__( '3', 'gamxo' ),
                    '4' => esc_html__( '4', 'gamxo' ),
                    '5' => esc_html__( '5', 'gamxo' ),
                    '6' => esc_html__( '6', 'gamxo' ),
                    '7' => esc_html__( '7', 'gamxo' ),
                    '8' => esc_html__( '8', 'gamxo' ),
                    '9' => esc_html__( '9', 'gamxo' ),
                    '10' => esc_html__( '10', 'gamxo' ),
                    '11' => esc_html__( '11', 'gamxo' ),
                    '12' => esc_html__( '12', 'gamxo' ),
                ),
                'description' => 'Total Columns 12',
            )
        );

        /*** Footer All ***/ 

        // Footer Style
        $wp_customize->add_setting( 'footer_style',
            array(
                'default' => $this->defaults['footer_style'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization'
            )
        );
        $wp_customize->add_control( new Customizer_Image_Radio_Control( $wp_customize, 'footer_style',
            array(
                'label' => __( 'Select Footer Default Layout', 'gamxo' ),
                'description' => esc_html__( 'You can set default footer form here.', 'gamxo' ),
                'section' => 'footer_layout_all',
                'choices' => array(
                    '1' => array(
                        'image' => trailingslashit( get_template_directory_uri() ) . 'assets/img/footer-1.jpg',
                        'name' => __( 'Layout 1', 'gamxo' )
                    ),                  
                    '2' => array(
                        'image' => trailingslashit( get_template_directory_uri() ) . 'assets/img/footer-2.jpg',
                        'name' => __( 'Layout 2', 'gamxo' )
                    ),
                    '3' => array(
                        'image' => trailingslashit( get_template_directory_uri() ) . 'assets/img/footer-3.jpg',
                        'name' => __( 'Layout 3', 'gamxo' )
                    ),
                )
            )
        ) );

        // Copyright On/Off
        $wp_customize->add_setting( 'copyright_area',
            array(
                'default' => $this->defaults['copyright_area'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_switch_sanitization',
            )
        );
        $wp_customize->add_control( new Customizer_Switch_Control( $wp_customize, 'copyright_area',
            array(
                'label' => esc_html__( 'Footer Copyright', 'gamxo' ),
                'section' => 'footer_layout_all',
            )
        ) );

        // Copyright Text
        $wp_customize->add_setting( 'copyright_text',
            array(
                'default' => $this->defaults['copyright_text'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_textarea_sanitization',
            )
        );
        $wp_customize->add_control( 'copyright_text',
            array(
                'label' => esc_html__( 'Copyright Text', 'gamxo' ),
                'section' => 'footer_layout_all',
                'type' => 'textarea',
                'active_callback' => 'rttheme_is_footer_copyright_enabled',
            )
        );

        // Copyright Background Color
        $wp_customize->add_setting('copyright_bg_color', 
            array(
                'default' => $this->defaults['copyright_bg_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'copyright_bg_color',
            array(
                'label' => esc_html__('Copyright Background Color', 'gamxo'),
                'section' => 'footer_layout_all', 
                'active_callback' => 'rttheme_is_footer_copyright_enabled',
            )
        ));

        // Copyright Text Color
        $wp_customize->add_setting('copyright_text_color', 
            array(
                'default' => $this->defaults['copyright_text_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'copyright_text_color',
            array(
                'label' => esc_html__('Copyright Text Color', 'gamxo'),
                'section' => 'footer_layout_all', 
                'active_callback' => 'rttheme_is_footer_copyright_enabled',
            )
        ));

        // Copyright Link Color
        $wp_customize->add_setting('copyright_link_color', 
            array(
                'default' => $this->defaults['copyright_link_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'copyright_link_color',
            array(
                'label' => esc_html__('Copyright Link Color', 'gamxo'),
                'section' => 'footer_layout_all', 
                'active_callback' => 'rttheme_is_footer_copyright_enabled',
            )
        )); 

        // Copyright Link Hover Color
        $wp_customize->add_setting('copyright_link_hover_color', 
            array(
                'default' => $this->defaults['copyright_link_hover_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'copyright_link_hover_color',
            array(
                'label' => esc_html__('Copyright Link Hover Color', 'gamxo'),
                'section' => 'footer_layout_all', 
                'active_callback' => 'rttheme_is_footer_copyright_enabled',
            )
        )); 
        
        /*** Footer One ***/

        // Footer One Title Color 
        $wp_customize->add_setting('footer1_title_color', 
            array(
                'default' => $this->defaults['footer1_title_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer1_title_color',
            array(
                'label' => esc_html__('Footer Title Color', 'gamxo'),
                'section' => 'footer_layout_1', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        ));  

        // Footer One Title Shape Color 
        $wp_customize->add_setting('footer1_title_shape_color', 
            array(
                'default' => $this->defaults['footer1_title_shape_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer1_title_shape_color',
            array(
                'label' => esc_html__('Footer Title Shape Color', 'gamxo'),
                'section' => 'footer_layout_1', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        )); 

        // Footer One Text Color  
        $wp_customize->add_setting('footer1_text_color', 
            array(
                'default' => $this->defaults['footer1_text_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer1_text_color',
            array(
                'label' => esc_html__('Footer Text Color', 'gamxo'),
                'section' => 'footer_layout_1', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        )); 

        // Footer One Link Color        
        $wp_customize->add_setting('footer1_link_color', 
            array(
                'default' => $this->defaults['footer1_link_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer1_link_color',
            array(
                'label' => esc_html__('Footer Link Color', 'gamxo'),
                'section' => 'footer_layout_1', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        ));  

        // Footer One Link Hover Color       
        $wp_customize->add_setting('footer1_link_hover_color', 
            array(
                'default' => $this->defaults['footer1_link_hover_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer1_link_hover_color',
            array(
                'label' => esc_html__('Footer Link Hover Color', 'gamxo'),
                'section' => 'footer_layout_1', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        )); 

        // Footer One Link Hover Background Color       
        $wp_customize->add_setting('footer1_link_hover_bg_color', 
            array(
                'default' => $this->defaults['footer1_link_hover_bg_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer1_link_hover_bg_color',
            array(
                'label' => esc_html__('Footer Link Hover Background Color', 'gamxo'),
                'section' => 'footer_layout_1', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        )); 

        // Footer One Background Type
        $wp_customize->add_setting( 'footer1_bg_type',
            array(
                'default' => $this->defaults['footer1_bg_type'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'footer1_bg_type',
            array(
                'label' => __( 'Background Type', 'gamxo' ),
                'section' => 'footer_layout_1',
                'description' => esc_html__( 'This is banner background type.', 'gamxo' ),
                'type' => 'select',
                'choices' => array(
                    'footer1_bg_color' => esc_html__( 'BG Color', 'gamxo' ),
                    'footer1_bg_img' => esc_html__( 'BG Image', 'gamxo' ),
                ),
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        );

        // Footer One Background Color
        $wp_customize->add_setting('footer1_bg_color', 
            array(
                'default' => $this->defaults['footer1_bg_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer1_bg_color',
            array(
                'label' => esc_html__('Background Color', 'gamxo'),
                'settings' => 'footer1_bg_color', 
                'section' => 'footer_layout_1', 
                'active_callback' => 'rttheme_footer1_bgcolor_type_condition',
            )
        ));

        // Footer One Background Image
        $wp_customize->add_setting( 'footer1_bg_img',
            array(
                'default' => $this->defaults['footer1_bg_img'],
                'transport' => 'refresh',
                'sanitize_callback' => 'absint',
            )
        );
        $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'footer1_bg_img',
            array(
                'label' => __( 'Background Image', 'gamxo' ),
                'description' => esc_html__( 'This is the description for the Media Control', 'gamxo' ),
                'section' => 'footer_layout_1',
                'mime_type' => 'image',
                'button_labels' => array(
                    'select' => __( 'Select File', 'gamxo' ),
                    'change' => __( 'Change File', 'gamxo' ),
                    'default' => __( 'Default', 'gamxo' ),
                    'remove' => __( 'Remove', 'gamxo' ),
                    'placeholder' => __( 'No file selected', 'gamxo' ),
                    'frame_title' => __( 'Select File', 'gamxo' ),
                    'frame_button' => __( 'Choose File', 'gamxo' ),
                ),
                'active_callback' => 'rttheme_footer1_bgimg_type_condition',
            )
        ) );  
        $wp_customize->add_setting( 'footer1_overlay_opacity',
            array(
                'default' => $this->defaults['footer1_overlay_opacity'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_text_sanitization',
            )
        );
        $wp_customize->add_control( 'footer1_overlay_opacity',
            array(
                'label' => __( 'Overlay Opacity', 'gamxo' ),
                'section' => 'footer_layout_1',
                'description' => esc_html__( 'Default Overlay Opacity 0 ( Input Opacity 0 to 1 Example: 0.75 )', 'gamxo' ),
                'type' => 'number',
                'active_callback' => 'rttheme_footer1_bgimg_type_condition',
            )
        );

        /*** Footer Two ***/

        // Footer Two Title Color 
        $wp_customize->add_setting('footer2_title_color', 
            array(
                'default' => $this->defaults['footer2_title_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer2_title_color',
            array(
                'label' => esc_html__('Footer Title Color', 'gamxo'),
                'section' => 'footer_layout_2', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        )); 

        // Footer Two Title Shape Color 
        $wp_customize->add_setting('footer2_title_shape_color', 
            array(
                'default' => $this->defaults['footer2_title_shape_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer2_title_shape_color',
            array(
                'label' => esc_html__('Footer Title Shape Color', 'gamxo'),
                'section' => 'footer_layout_2', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        ));  

        // Footer Two Text Color  
        $wp_customize->add_setting('footer2_text_color', 
            array(
                'default' => $this->defaults['footer2_text_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer2_text_color',
            array(
                'label' => esc_html__('Footer Text Color', 'gamxo'),
                'section' => 'footer_layout_2', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        )); 

        // Footer Two Link Color        
        $wp_customize->add_setting('footer2_link_color', 
            array(
                'default' => $this->defaults['footer2_link_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer2_link_color',
            array(
                'label' => esc_html__('Footer Link Color', 'gamxo'),
                'section' => 'footer_layout_2', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        ));  

        // Footer Two Link Hover Color       
        $wp_customize->add_setting('footer2_link_hover_color', 
            array(
                'default' => $this->defaults['footer2_link_hover_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer2_link_hover_color',
            array(
                'label' => esc_html__('Footer Link Hover Color', 'gamxo'),
                'section' => 'footer_layout_2', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        )); 
        // Footer One Link Hover Background Color       
        $wp_customize->add_setting('footer2_link_hover_bg_color', 
            array(
                'default' => $this->defaults['footer2_link_hover_bg_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer2_link_hover_bg_color',
            array(
                'label' => esc_html__('Footer Link Hover Background Color', 'gamxo'),
                'section' => 'footer_layout_2', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        )); 

        // Footer Two Background Type
        $wp_customize->add_setting( 'footer2_bg_type',
            array(
                'default' => $this->defaults['footer2_bg_type'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'footer2_bg_type',
            array(
                'label' => __( 'Background Type', 'gamxo' ),
                'section' => 'footer_layout_2',
                'description' => esc_html__( 'This is banner background type.', 'gamxo' ),
                'type' => 'select',
                'choices' => array(
                    'footer2_bg_color' => esc_html__( 'BG Color', 'gamxo' ),
                    'footer2_bg_img' => esc_html__( 'BG Image', 'gamxo' ),
                ),
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        );

        // Footer Two Background Color
        $wp_customize->add_setting('footer2_bg_color', 
            array(
                'default' => $this->defaults['footer2_bg_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer2_bg_color',
            array(
                'label' => esc_html__('Background Color', 'gamxo'),
                'settings' => 'footer2_bg_color', 
                'section' => 'footer_layout_2', 
                'active_callback' => 'rttheme_footer2_bgcolor_type_condition',
            )
        ));

        // Footer Two Background Image
        $wp_customize->add_setting( 'footer2_bg_img',
            array(
                'default' => $this->defaults['footer2_bg_img'],
                'transport' => 'refresh',
                'sanitize_callback' => 'absint',
            )
        );
        $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'footer2_bg_img',
            array(
                'label' => __( 'Background Image', 'gamxo' ),
                'description' => esc_html__( 'This is the description for the Media Control', 'gamxo' ),
                'section' => 'footer_layout_2',
                'mime_type' => 'image',
                'button_labels' => array(
                    'select' => __( 'Select File', 'gamxo' ),
                    'change' => __( 'Change File', 'gamxo' ),
                    'default' => __( 'Default', 'gamxo' ),
                    'remove' => __( 'Remove', 'gamxo' ),
                    'placeholder' => __( 'No file selected', 'gamxo' ),
                    'frame_title' => __( 'Select File', 'gamxo' ),
                    'frame_button' => __( 'Choose File', 'gamxo' ),
                ),
                'active_callback' => 'rttheme_footer2_bgimg_type_condition',
            )
        ) ); 
        $wp_customize->add_setting( 'footer2_overlay_opacity',
            array(
                'default' => $this->defaults['footer2_overlay_opacity'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_text_sanitization',
            )
        );
        $wp_customize->add_control( 'footer2_overlay_opacity',
            array(
                'label' => __( 'Overlay Opacity', 'gamxo' ),
                'section' => 'footer_layout_2',
                'description' => esc_html__( 'Default Overlay Opacity 0 ( Input Opacity 0 to 1 Example: 0.75 )', 'gamxo' ),
                'type' => 'number',
                'active_callback' => 'rttheme_footer2_bgimg_type_condition',
            )
        ); 

        /*** Footer Three ***/

        // Footer Three Title Color 
        $wp_customize->add_setting('footer3_title_color', 
            array(
                'default' => $this->defaults['footer3_title_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer3_title_color',
            array(
                'label' => esc_html__('Footer Title Color', 'gamxo'),
                'section' => 'footer_layout_3', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        ));  

        // Footer Three Title Shape Color 
        $wp_customize->add_setting('footer3_title_shape_color', 
            array(
                'default' => $this->defaults['footer3_title_shape_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer3_title_shape_color',
            array(
                'label' => esc_html__('Footer Title Shape Color', 'gamxo'),
                'section' => 'footer_layout_3', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        )); 

        // Footer Three Text Color  
        $wp_customize->add_setting('footer3_text_color', 
            array(
                'default' => $this->defaults['footer3_text_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer3_text_color',
            array(
                'label' => esc_html__('Footer Text Color', 'gamxo'),
                'section' => 'footer_layout_3', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        )); 

        // Footer Three Link Color        
        $wp_customize->add_setting('footer3_link_color', 
            array(
                'default' => $this->defaults['footer3_link_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer3_link_color',
            array(
                'label' => esc_html__('Footer Link Color', 'gamxo'),
                'section' => 'footer_layout_3', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        ));  

        // Footer Three Link Hover Color       
        $wp_customize->add_setting('footer3_link_hover_color', 
            array(
                'default' => $this->defaults['footer3_link_hover_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer3_link_hover_color',
            array(
                'label' => esc_html__('Footer Link Hover Color', 'gamxo'),
                'section' => 'footer_layout_3', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        )); 

        // Footer Three Link Hover Background Color       
        $wp_customize->add_setting('footer3_link_hover_bg_color', 
            array(
                'default' => $this->defaults['footer3_link_hover_bg_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer3_link_hover_bg_color',
            array(
                'label' => esc_html__('Footer Link Hover Background Color', 'gamxo'),
                'section' => 'footer_layout_3', 
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        )); 

        // Footer Three Background Type
        $wp_customize->add_setting( 'footer3_bg_type',
            array(
                'default' => $this->defaults['footer3_bg_type'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'footer3_bg_type',
            array(
                'label' => __( 'Background Type', 'gamxo' ),
                'section' => 'footer_layout_3',
                'description' => esc_html__( 'This is banner background type.', 'gamxo' ),
                'type' => 'select',
                'choices' => array(
                    'footer3_bg_color' => esc_html__( 'BG Color', 'gamxo' ),
                    'footer3_bg_img' => esc_html__( 'BG Image', 'gamxo' ),
                ),
                'active_callback' => 'rttheme_is_footer_enabled',
            )
        );         

        // Footer Three Background Color
        $wp_customize->add_setting('footer3_bg_color', 
            array(
                'default' => $this->defaults['footer3_bg_color'],
                'type' => 'theme_mod', 
                'capability' => 'edit_theme_options', 
                'transport' => 'refresh', 
                'sanitize_callback' => 'sanitize_hex_color',
            )
        );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'footer3_bg_color',
            array(
                'label' => esc_html__('Background Color', 'gamxo'),
                'settings' => 'footer3_bg_color', 
                'section' => 'footer_layout_3', 
                'active_callback' => 'rttheme_footer3_bgcolor_type_condition',
            )
        ));

        // Footer Three Background Image
        $wp_customize->add_setting( 'footer3_bg_img',
            array(
                'default' => $this->defaults['footer3_bg_img'],
                'transport' => 'refresh',
                'sanitize_callback' => 'absint',
            )
        );
        $wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'footer3_bg_img',
            array(
                'label' => __( 'Background Image', 'gamxo' ),
                'description' => esc_html__( 'This is the description for the Media Control', 'gamxo' ),
                'section' => 'footer_layout_3',
                'mime_type' => 'image',
                'button_labels' => array(
                    'select' => __( 'Select File', 'gamxo' ),
                    'change' => __( 'Change File', 'gamxo' ),
                    'default' => __( 'Default', 'gamxo' ),
                    'remove' => __( 'Remove', 'gamxo' ),
                    'placeholder' => __( 'No file selected', 'gamxo' ),
                    'frame_title' => __( 'Select File', 'gamxo' ),
                    'frame_button' => __( 'Choose File', 'gamxo' ),
                ),
                'active_callback' => 'rttheme_footer3_bgimg_type_condition',
            )
        ) ); 
        $wp_customize->add_setting( 'footer3_overlay_opacity',
            array(
                'default' => $this->defaults['footer3_overlay_opacity'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_text_sanitization',
            )
        );
        $wp_customize->add_control( 'footer3_overlay_opacity',
            array(
                'label' => __( 'Overlay Opacity', 'gamxo' ),
                'section' => 'footer_layout_3',
                'description' => esc_html__( 'Default Overlay Opacity 0 ( Input Opacity 0 to 1 Example: 0.1 )', 'gamxo' ),
                'type' => 'number',
                'active_callback' => 'rttheme_footer3_bgimg_type_condition',
            )
        );     
    }
}

/**
 * Initialise our Customizer settings only when they're required
 */
if ( class_exists( 'WP_Customize_Control' ) ) {
    new GamxoTheme_Footer_Settings();
}
