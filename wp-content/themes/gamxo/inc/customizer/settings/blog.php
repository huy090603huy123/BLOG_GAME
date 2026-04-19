<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */
namespace radiustheme\gamxo\Customizer\Settings;

use radiustheme\gamxo\Customizer\GamxoTheme_Customizer;
use radiustheme\gamxo\Customizer\Controls\Customizer_Switch_Control;
use radiustheme\gamxo\Customizer\Controls\Customizer_Image_Radio_Control;
use WP_Customize_Media_Control;
use WP_Customize_Color_Control;

/**
 * Adds the individual sections, settings, and controls to the theme customizer
 */
class GamxoTheme_Blog_Post_Settings extends GamxoTheme_Customizer {

	public function __construct() {
	    parent::instance();
        $this->populated_default_data();
        // Add Controls
        add_action( 'customize_register', array( $this, 'register_blog_post_controls' ) );
	}

    /**
     * Blog Post Controls
     */
    public function register_blog_post_controls( $wp_customize ) {

        // Blog Post Style
        $wp_customize->add_setting( 'blog_style',
            array(
                'default' => $this->defaults['blog_style'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization'
            )
        );
        $wp_customize->add_control( new Customizer_Image_Radio_Control( $wp_customize, 'blog_style',
            array(
                'label' => __( 'Blog/Archive Layout', 'gamxo' ),
                'description' => esc_html__( 'Blog Post layout variation you can selecr and use.', 'gamxo' ),
                'section' => 'blog_post_settings_section',
                'choices' => array(
                    'style1' => array(
                        'image' => trailingslashit( get_template_directory_uri() ) . 'assets/img/blog1.png',
                        'name' => __( 'Layout 1', 'gamxo' )
                    ),
                    'style2' => array(
                        'image' => trailingslashit( get_template_directory_uri() ) . 'assets/img/blog1.png',
                        'name' => __( 'Layout 2', 'gamxo' )
                    ),
                    'style3' => array(
                        'image' => trailingslashit( get_template_directory_uri() ) . 'assets/img/blog1.png',
                        'name' => __( 'Layout 3', 'gamxo' )
                    ),
                    'style4' => array(
                        'image' => trailingslashit( get_template_directory_uri() ) . 'assets/img/blog1.png',
                        'name' => __( 'Layout 4', 'gamxo' )
                    ),
                    'style5' => array(
                        'image' => trailingslashit( get_template_directory_uri() ) . 'assets/img/blog3.png',
                        'name' => __( 'Layout 5', 'gamxo' )
                    ),
                    'style6' => array(
                        'image' => trailingslashit( get_template_directory_uri() ) . 'assets/img/blog3.png',
                        'name' => __( 'Layout 6', 'gamxo' )
                    ),
                )
            )
        ) );
        /*Loadmore*/
        $wp_customize->add_setting( 'blog_loadmore',
            array(
                'default' => $this->defaults['blog_loadmore'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'blog_loadmore',
            array(
                'label' => __( 'Blog Pagination', 'gamxo' ),
                'section' => 'blog_post_settings_section',
                'type' => 'select',
                'choices' => array(
                    'pagination' => esc_html__( 'Pagination', 'gamxo' ),
                    'loadmore' => esc_html__( 'Load More', 'gamxo' ),
                ),
            )
        );
        $wp_customize->add_setting( 'load_more_limit',
            array(
                'default' => $this->defaults['load_more_limit'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_text_sanitization',
            )
        );
        $wp_customize->add_control( 'load_more_limit',
            array(
                'label' => __( 'Load More Limit', 'gamxo' ),
                'section' => 'blog_post_settings_section',
                'type' => 'number',
            )
        );	
		$wp_customize->add_setting( 'post_content_limit',
            array(
                'default' => $this->defaults['post_content_limit'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_text_sanitization',
            )
        );
        $wp_customize->add_control( 'post_content_limit',
            array(
                'label' => __( 'Blog Content Limit', 'gamxo' ),
                'section' => 'blog_post_settings_section',
                'type' => 'text',
            )
        );		
		$wp_customize->add_setting( 'blog_content',
            array(
                'default' => $this->defaults['blog_content'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_switch_sanitization',
            )
        );
        $wp_customize->add_control( new Customizer_Switch_Control( $wp_customize, 'blog_content',
            array(
                'label' => __( 'Show Content', 'gamxo' ),
                'section' => 'blog_post_settings_section',
            )
        ) );		
		$wp_customize->add_setting( 'blog_date',
            array(
                'default' => $this->defaults['blog_date'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_switch_sanitization',
            )
        );
        $wp_customize->add_control( new Customizer_Switch_Control( $wp_customize, 'blog_date',
            array(
                'label' => __( 'Show Date', 'gamxo' ),
                'section' => 'blog_post_settings_section',
            )
        ) );
		
		$wp_customize->add_setting( 'blog_author_name',
            array(
                'default' => $this->defaults['blog_author_name'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_switch_sanitization',
            )
        );
        $wp_customize->add_control( new Customizer_Switch_Control( $wp_customize, 'blog_author_name',
            array(
                'label' => __( 'Show Author', 'gamxo' ),
                'section' => 'blog_post_settings_section',
            )
        ) );		
		$wp_customize->add_setting( 'blog_comment_num',
            array(
                'default' => $this->defaults['blog_comment_num'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_switch_sanitization',
            )
        );
        $wp_customize->add_control( new Customizer_Switch_Control( $wp_customize, 'blog_comment_num',
            array(
                'label' => __( 'Show Comment', 'gamxo' ),
                'section' => 'blog_post_settings_section',
            )
        ) );		
		$wp_customize->add_setting( 'blog_cats',
            array(
                'default' => $this->defaults['blog_cats'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_switch_sanitization',
            )
        );
        $wp_customize->add_control( new Customizer_Switch_Control( $wp_customize, 'blog_cats',
            array(
                'label' => __( 'Show Category', 'gamxo' ),
                'section' => 'blog_post_settings_section',
            )
        ) );
		if(class_exists('Gamxo_Core')){
            $wp_customize->add_setting( 'blog_view',
            array(
                'default' => $this->defaults['blog_view'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_switch_sanitization',
            )
            );
            $wp_customize->add_control( new Customizer_Switch_Control( $wp_customize, 'blog_view',
                array(
                    'label' => __( 'Show Views', 'gamxo' ),
                    'section' => 'blog_post_settings_section',
                )
            ) );
            $wp_customize->add_setting( 'blog_length',
            array(
                'default' => $this->defaults['blog_length'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_switch_sanitization',
            )
            );
            $wp_customize->add_control( new Customizer_Switch_Control( $wp_customize, 'blog_length',
                array(
                    'label' => __( 'Show Reading Length', 'gamxo' ),
                    'section' => 'blog_post_settings_section',
                )
            ) );
        }
		
        $wp_customize->add_setting( 'button_text',
            array(
                'default' => $this->defaults['button_text'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_text_sanitization',
            )
        );
        $wp_customize->add_control( 'button_text',
            array(
                'label' => __( 'Read More Button Text', 'gamxo' ),
                'section' => 'blog_post_settings_section',
                'type' => 'text',
            )
        );

        // $wp_customize->add_setting( 'blog_post_sort',
        //     array(
        //         'default' => $this->defaults['blog_post_sort'],
        //         'transport' => 'refresh',
        //         'sanitize_callback' => 'rttheme_radio_sanitization',
        //     )
        // );
        // $wp_customize->add_control( 'blog_post_sort',
        //     array(
        //         'label' => __( 'Post Sort', 'gamxo' ),
        //         'section' => 'blog_post_settings_section',
        //         'description' => esc_html__( 'Display post Order', 'gamxo' ),
        //         'type' => 'select',
        //         'choices' => array(
        //             'recent' => esc_html__( 'Recent Posts', 'gamxo' ),
        //             'title' => esc_html__( 'Random Posts', 'gamxo' ),
        //             'modified' => esc_html__( 'Last Modified Posts', 'gamxo' ),
        //             'popular' => esc_html__( 'Most Commented posts', 'gamxo' ),
        //             'views' => esc_html__( 'Most Viewed posts', 'gamxo' ),
        //         )
        //     )
        // );

        /*Author bg image*/
        $wp_customize->add_setting('author_bg_image',
            array(
              'default'           => $this->defaults['author_bg_image'],
              'transport'         => 'refresh',
              'sanitize_callback' => 'absint',
            )
        );
        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize, 'author_bg_image',
            array(
                'label'         => esc_html__('Author Top Background', 'gamxo'),
                'description'   => esc_html__('This is the description for the Media Control', 'gamxo'),
                'section'       => 'blog_post_settings_section',
                'mime_type'     => 'image',
                'button_labels' => array(
                    'select'       => esc_html__('Select File', 'gamxo'),
                    'change'       => esc_html__('Change File', 'gamxo'),
                    'default'      => esc_html__('Default', 'gamxo'),
                    'remove'       => esc_html__('Remove', 'gamxo'),
                    'placeholder'  => esc_html__('No file selected', 'gamxo'),
                    'frame_title'  => esc_html__('Select File', 'gamxo'),
                    'frame_button' => esc_html__('Choose File', 'gamxo'),
                ),
            )
        ));

        /*Animation*/
        $wp_customize->add_setting( 'blog_animation',
            array(
                'default' => $this->defaults['blog_animation'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'blog_animation',
            array(
                'label' => __( 'Animation On/Off', 'gamxo' ),
                'section' => 'blog_post_settings_section',
                'type' => 'select',
                'choices' => array(
                    'wow' => esc_html__( 'Animation On', 'gamxo' ),
                    'hide' => esc_html__( 'Animation Off', 'gamxo' ),
                ),
            )
        );

        $wp_customize->add_setting( 'blog_animation_effect',
            array(
                'default' => $this->defaults['blog_animation_effect'],
                'transport' => 'refresh',
                'sanitize_callback' => 'rttheme_radio_sanitization',
            )
        );
        $wp_customize->add_control( 'blog_animation_effect',
            array(
                'label' => __( 'Entrance Animation', 'gamxo' ),
                'section' => 'blog_post_settings_section',
                'type' => 'select',
                'choices' => array(
                    'none' => esc_html__( 'none', 'gamxo' ),
                    'bounce' => esc_html__( 'bounce', 'gamxo' ),
                    'flash' => esc_html__( 'flash', 'gamxo' ),
                    'pulse' => esc_html__( 'pulse', 'gamxo' ),
                    'rubberBand' => esc_html__( 'rubberBand', 'gamxo' ),
                    'shakeX' => esc_html__( 'shakeX', 'gamxo' ),
                    'shakeY' => esc_html__( 'shakeY', 'gamxo' ),
                    'headShake' => esc_html__( 'headShake', 'gamxo' ),
                    'swing' => esc_html__( 'swing', 'gamxo' ),                 
                    'fadeIn' => esc_html__( 'fadeIn', 'gamxo' ),
                    'fadeInDown' => esc_html__( 'fadeInDown', 'gamxo' ),
                    'fadeInLeft' => esc_html__( 'fadeInLeft', 'gamxo' ),
                    'fadeInRight' => esc_html__( 'fadeInRight', 'gamxo' ),
                    'fadeInUp' => esc_html__( 'fadeInUp', 'gamxo' ),                   
                    'bounceIn' => esc_html__( 'bounceIn', 'gamxo' ),
                    'bounceInDown' => esc_html__( 'bounceInDown', 'gamxo' ),
                    'bounceInLeft' => esc_html__( 'bounceInLeft', 'gamxo' ),
                    'bounceInRight' => esc_html__( 'bounceInRight', 'gamxo' ),
                    'bounceInUp' => esc_html__( 'bounceInUp', 'gamxo' ),           
                    'slideInDown' => esc_html__( 'slideInDown', 'gamxo' ),
                    'slideInLeft' => esc_html__( 'slideInLeft', 'gamxo' ),
                    'slideInRight' => esc_html__( 'slideInRight', 'gamxo' ),
                    'slideInUp' => esc_html__( 'slideInUp', 'gamxo' ), 
                ),
            )
        );

    }

}

/**
 * Initialise our Customizer settings only when they're required
 */
if ( class_exists( 'WP_Customize_Control' ) ) {
	new GamxoTheme_Blog_Post_Settings();
}
