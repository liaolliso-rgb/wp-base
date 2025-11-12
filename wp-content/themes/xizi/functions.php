<?php
function my_custom_login() {
    ?>
    <style type="text/css">
        .login h1 a {
            background-image: url('<?php echo get_stylesheet_directory_uri(); ?>/images/custom-logo.png') !important;
            background-size: 80px;
            width: 80px;
            height: 80px;
            pointer-events: none !important;
            cursor: default !important;
            text-decoration: none !important;
            color: inherit !important;
        }
        body.login div#login form p#pass-strength-meter,
        body.login .language-switcher {
            display: none !important;
        }
        #backtoblog {
            display: none !important;
        }
        #login {
            width: 420px !important;
        }

        #contextual-help-link-wrap {
            display: none !important;
        }
    </style>
    <?php
}
add_action('login_enqueue_scripts', 'my_custom_login');

add_action('admin_init', function() {
    if (!is_super_admin()) {
        remove_meta_box('dashboard_site_health', 'dashboard', 'normal');
        remove_meta_box('dashboard_primary', 'dashboard', 'side');
    }
});

add_action('admin_head', function() {
    $screen = get_current_screen();
    if ( $screen && !is_super_admin()) {
        $screen->remove_help_tabs();
    }
});

add_action('admin_menu', function() {
    $menus_to_remove = [
        //'index.php',                // Dashboard
        //'edit.php',                 // Posts
        //'edit.php?post_type=page',  // Pages
        //'upload.php',               // Media
        //'edit-comments.php',        // Comments
        'themes.php',               // Appearance
        'plugins.php',              // Plugins
        //'users.php',                // Users
        'tools.php',                // Tools
        'options-general.php',      // Settings
        'edit.php?post_type=acf-field-group', //ACF
        'update-core.php',              // Update Core
    ];
    if (!is_super_admin()) {
        foreach ( $menus_to_remove as $menu ) {
            remove_menu_page( $menu );
        }
        remove_submenu_page( 'index.php', 'update-core.php' );
    }
});

add_action('admin_enqueue_scripts', function() {
    wp_enqueue_style(
        'my-admin-style',
        get_stylesheet_directory_uri() . '/css/admin-style.css', // path inside your child theme
        [],
        filemtime( get_stylesheet_directory() . '/css/admin-style.css' ) // cache‑bust
    );
});

// Replace WordPress logo in admin bar with custom logo
add_action( 'wp_before_admin_bar_render', function() {
    global $wp_admin_bar;
    $wp_admin_bar->remove_node('wp-logo');
}, 1);
// add_action( 'admin_bar_menu', function( $wp_admin_bar ) {
//     $custom_logo = get_stylesheet_directory_uri() . '/images/custom-logo.png'; // your logo
//     $wp_admin_bar->add_node([
//         'id'    => 'wp-cust-logo',
//         'title' => '<img src="' . esc_url( $custom_logo ) . '" style="height:24px;width:auto;vertical-align:middle;margin-right:5px;" alt="My Logo">',
//         'href'  => home_url(),
//         'meta'   => [
//             'position' => 0  // lower = left, higher = right
//         ]
//     ]);
// }, 1);