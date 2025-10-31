<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/** CSS child dépend du parent */
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'astra-child-style',
        get_stylesheet_uri(),
        [ 'astra-theme-css' ],
        wp_get_theme()->get( 'Version' )
    );
}, 20 );

/** Kill tout le footer Astra puis injecter le tien */
add_action( 'wp', function () {
    // Supprime toutes les callbacks déjà ajoutées au hook astra_footer
    remove_all_actions( 'astra_footer', 'astra_header');

    // Ajoute TON footer
    add_action( 'astra_footer', 'astra_child_footer_markup' );

    add_action( 'astra_header', 'astra_child_header_markup' );
} );

function astra_child_footer_markup() { ?>
<footer class="site-footer ast-container footer-professional">
    <div class="footer-grid">
        <div class="footer-col">
            <h4>À propos</h4>
            <p>Développeur web spécialisé en sites performants et accessibles. Portfolio personnel de projets web modernes.</p>
        </div>

        <div class="footer-col">
            <h4>Liens rapides</h4>
            <ul>
                <li><a href="/portfolio">Portfolio</a></li>
                <li><a href="/contact">Contact</a></li>
                <li><a href="/blog">Blog</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Suivez-moi</h4>
            <p>
                <a href="https://linkedin.com" target="_blank" rel="noopener">LinkedIn</a> •
                <a href="https://github.com" target="_blank" rel="noopener">GitHub</a> •
                <a href="https://twitter.com" target="_blank" rel="noopener">Twitter</a>
            </p>
            <p class="copy">© <?php echo date('Y'); ?> — Cellou Sow</p>
        </div>
    </div>
</footer>
<?php }

function astra_child_header_markup() { ?>
<header class="site-header ast-container sticky-header">
    <div class="header-grid">
        
        <div class="header-title">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-name">Cellou</a>
        </div>

        
        <nav class="header-nav">
            <ul class="header-menu">
                <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Accueil</a></li>
                <li><a href="<?php echo esc_url( home_url( '/projets' ) ); ?>">Projets</a></li>
                <li><a href="<?php echo esc_url( home_url( '/competences' ) ); ?>">Compétences</a></li>
                <li><a href="<?php echo esc_url( home_url( '/a-propos' ) ); ?>">À propos</a></li>
            </ul>
        </nav>

    
        <div class="header-cta">
            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="btn-header">Contactez-moi</a>
        </div>
    </div>
</header>
<?php }


