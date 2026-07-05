<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="masthead" class="site-header">
    <div class="container header-container">
        <div class="site-logo">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                <?php bloginfo( 'name' ); ?>
            </a>
        </div>

        <button id="menu-toggle" class="menu-toggle" aria-controls="site-navigation" aria-expanded="false" style="display: none;">
            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>

        <nav id="site-navigation" class="main-navigation">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'fallback_cb'    => 'restaurante_elegante_menu_fallback',
                )
            );
            
            // Función fallback para cuando aún no hay un menú creado en WordPress
            function restaurante_elegante_menu_fallback() {
                echo '<ul>';
                echo '<li><a href="#welcome">Inicio</a></li>';
                echo '<li><a href="#menu">Nuestra Carta</a></li>';
                echo '<li><a href="#booking">Reservas</a></li>';
                echo '</ul>';
            }
            ?>
        </nav>
    </div>
</header>
