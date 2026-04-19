<?php
/**
 * @author  RadiusTheme
 * @since   1.0
 * @version 1.0
 */

$nav_menu_args = GamxoTheme_Helper::nav_menu_args();

if( !empty( GamxoTheme::$options['logo'] ) ) {
    $logo_dark = wp_get_attachment_image( GamxoTheme::$options['logo'], 'full' );
    $gamxo_dark_logo = $logo_dark;
}else {
    $gamxo_dark_logo = get_bloginfo( 'name' ); 
}

?>

<div class="rt-header-menu mean-container" id="meanmenu"> 
    <?php if ( GamxoTheme::$options['mobile_topbar'] ) { ?>
        <?php get_template_part('template-parts/header/mobile', 'topbar');?>
    <?php } ?>
    <div id="mobile-sticky-placeholder"></div>
    <div class="mobile-mene-bar" id="mobile-men-bar">
        <div class="mean-bar">
            <?php if ( has_nav_menu( 'primary' ) ) { ?>
            <span class="sidebarBtn ">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </span>
            <?php } ?>
            <div class="mobile-logo site-branding">
                <a class="dark-logo" href="<?php echo esc_url(home_url('/'));?>"><?php echo wp_kses( $gamxo_dark_logo, 'alltext_allow' ); ?></a>
            </div> 
            <?php if ( GamxoTheme::$options['mobile_search'] ) { ?>
            <div class="info"><?php get_template_part( 'template-parts/header/icon', 'search' );?></div>
            <?php } ?>
        </div>    
        <div class="rt-slide-nav">
            <div class="offscreen-navigation">
                <?php
                    if ( has_nav_menu( 'primary' ) ) {
                        wp_nav_menu( $nav_menu_args );
                     } 
                ?>
            </div>
        </div>
    </div>
</div>
