<header class="header-anchors fp-header">
    <div class="header-columns">
        <div class="header-logo">
            <a href="<?php echo get_bloginfo('url'); ?>">
                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/clad-logo.svg" alt="CLAD Consulting" />
            </a>
        </div>
        <div class="header-menu">
            <button class="hamburger-btn" aria-label="Main menu">
                <span class="line-1"></span>
                <span class="line-2"></span>
                <span class="line-3"></span>
            </button>
            <nav class="main-menu">
                <?php echo get_main_menu(); ?>
            </nav>
        </div>
    </div>
</header>