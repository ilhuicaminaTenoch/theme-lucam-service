<?php
/**
 *----------------- include ------------------------------------------
 */


include_once(get_template_directory() . '/inc/tools.php');
include_once(get_template_directory() . '/inc/plugins/plugins.php');
include_once(get_template_directory() . '/inc/panel.php');
include_once(get_template_directory() . '/inc/meta-box.php');
include_once(get_template_directory() . '/inc/walker/webdevia_walker.php');

load_theme_textdomain("locksmith", get_template_directory() . '/languages');


/**
 *--------------------------------------------------------------------
 */
/**
 * Sets up the content width value based on the theme's design and stylesheet.
 */
if (!isset($content_width))
  $content_width = 625;

/* Add post formats */

if (function_exists('add_theme_support')) {
  add_theme_support('post-thumbnails');
  add_theme_support('post-formats', array('gallery', 'link', 'quote', 'video', 'audio'));
  add_theme_support('automatic-feed-links');
  add_theme_support('custom-background');
  add_theme_support('title-tag');
  add_theme_support('html5', array('search-form'));
  add_theme_support('woocommerce');
  $defaults = array(
    'default-image' => '',
    'random-default' => false,
    'width' => 0,
    'height' => 0,
    'flex-height' => false,
    'flex-width' => false,
    'default-text-color' => '',
    'header-text' => true,
    'uploads' => true,
    'wp-head-callback' => '',
    'admin-head-callback' => '',
    'admin-preview-callback' => '',
    'video' => false,
    'video-active-callback' => 'is_front_page',
  );
  add_theme_support('custom-header', $defaults);

  add_theme_support('editor-styles');
  add_editor_style('editor.css');
  add_theme_support('align-wide');
  add_theme_support('editor-color-palette', array(
    array(
      'name' => esc_html__('Primary Color', 'locksmith'),
      'slug' => 'primary',
      'color' => 'rgba(254,203,24,1)',
    ),
    array(
      'name' => esc_html__('Secondary color ', 'locksmith'),
      'slug' => 'secondary ',
      'color' => 'rgba(0,0,0,1)',
    ),
  ));
  add_theme_support('editor-font-sizes', array(
    array(
      'name' => esc_html__('small', 'locksmith'),
      'shortName' => esc_html__('S', 'locksmith'),
      'size' => 14,
      'slug' => 'small'
    ),
    array(
      'name' => esc_html__('regular', 'locksmith'),
      'shortName' => esc_html__('M', 'locksmith'),
      'size' => 16,
      'slug' => 'regular'
    ),
    array(
      'name' => esc_html__('large', 'locksmith'),
      'shortName' => esc_html__('L', 'locksmith'),
      'size' => 18,
      'slug' => 'large'
    ),
  ));

}

/**
 *--------------- Image presets-----------
 */

add_image_size('locksmith_blog-thumb', 840, 424, true);
add_image_size('locksmith_blog', 368, 193, true);
add_image_size('locksmith_portfolio', 380, 254, true);
add_image_size('locksmith_portfolio_760x500', 760, 500, true);
add_image_size('locksmith_testimonial', 250, 250, true);
add_image_size('locksmith_team', 445, 445, true);


/**
 *-----------------add sidebar------------------------------------------
 */

function locksmith_widgets_init() {
  register_sidebar(array(
    'name' => esc_html__('Sidebar', 'locksmith'),
    'id' => 'sidebar',
    'before_widget' => '<section id="%1$s" class="widget %2$s">',
    'after_widget' => '</section>',
    'before_title' => '<h2 class="block-title">',
    'after_title' => '</h2>',
  ));
  register_sidebar(array(
    'name' => esc_html__('Footer 1', 'locksmith'),
    'id' => 'footer-1',
    'before_widget' => '<li>',
    'after_widget' => '</li>',
    'before_title' => '<h2 class="block-title">',
    'after_title' => '</h2>',
  ));

  register_sidebar(array(
    'name' => esc_html__('Footer 2', 'locksmith'),
    'id' => 'footer-2',
    'before_widget' => '<li>',
    'after_widget' => '</li>',
    'before_title' => '<h2 class="block-title">',
    'after_title' => '</h2>',
  ));
  register_sidebar(array(
    'name' => esc_html__('Footer 3', 'locksmith'),
    'id' => 'footer-3',
    'before_widget' => '<li>',
    'after_widget' => '</li>',
    'before_title' => '<h2 class="block-title">',
    'after_title' => '</h2>',
  ));
  register_sidebar(array('name' => esc_html__('Woocommerce Sidebar', 'locksmith'),
    'id' => 'shop-widgets',
    'description' => esc_html__('Appears on the shop page of your website.', 'locksmith'),
    'before_widget' => '<div id="%1$s" class="widget %2$s shop-widgets sidebar">',
    'after_widget' => '</div>',
    'before_title' => '<h2 class="block-title">',
    'after_title' => '</h2>',
  ));
}

add_action('widgets_init', 'locksmith_widgets_init');


//____________navigation____________

register_nav_menus(array(
  'primary' => esc_html__('Primary Navigation', 'locksmith'),
));
function locksmith_main_menu_fallback() {
  echo '<div class="empty-menu">';
  echo __('Please assign a menu to the primary menu location under ', 'locksmith'); ?>
  <a
    href="<?php echo get_admin_url(get_current_blog_id(), 'nav-menus.php') ?>"><?php echo esc_html__('Menus Settings', 'locksmith'); ?></a>
  </div> <?php
}

function locksmith_register_locksmith_menu() {
  register_nav_menu('footer', esc_html__('Footer', 'locksmith'));
}

add_action('init', 'locksmith_register_locksmith_menu');
//--------load css and js----------------------------
function locksmith_theme_add_editor_styles() {
  add_editor_style('custom-editor-style.css');
}

add_action('admin_init', 'locksmith_theme_add_editor_styles');

function locksmith_fonts_url($font_body_name, $locksmith_font_weight_style, $locksmith_main_text_font_subsets) {
  $font_url = '';

  /*
  Translators: If there are characters in your language that are not supported
  by chosen font(s), translate this to 'off'. Do not translate into your own language.
   */
  if ('off' !== _x('on', 'Google font: on or off', 'locksmith')) {
    $font_url = add_query_arg('family', urlencode($font_body_name . ':' . $locksmith_font_weight_style . '&subset=' . $locksmith_main_text_font_subsets), "//fonts.googleapis.com/css");
  }
  return $font_url;
}


function locksmith_load_js_css_file() {


  $font_body_name = locksmith_get_option('locksmith_body_font_familly', 'Open Sans');
  $locksmith_font_weight_style = locksmith_get_option('locksmith_body_font_weight', '400');
  $locksmith_main_text_font_subsets = locksmith_get_option('locksmith_main-text-font-subsets', 'latin');

  $font_header_name = locksmith_get_option('locksmith_head_font_familly', 'Raleway');
  $locksmith_heading_font_weight_style = locksmith_get_option('locksmith_heading-font-weight-style', '400');
  $locksmith_heading_text_font_subsets = locksmith_get_option('locksmith_heading-text-font-subsets', 'latin');

  $locksmith_navigation_font_familly = locksmith_get_option('locksmith_navigation_font_familly', 'Raleway');
  $locksmith_navigation_font_weight_style = locksmith_get_option('locksmith_navigation-font-weight-style', '400');
  $locksmith_navigation_text_font_subsets = locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin');


  // Enqueue body font
  if ($font_body_name != "default") {
    wp_enqueue_style('wd-fonts-body', locksmith_fonts_url($font_body_name, $locksmith_font_weight_style, $locksmith_main_text_font_subsets), array(), '1.0.0');
  } else {
    wp_enqueue_style('wd-fonts-body', locksmith_fonts_url('Open Sans', '400,300,700', 'latin,latin-ext'), array(), '1.0.0');
  }
  // Enqueue headers font
  if ($font_header_name != "default") {
    wp_enqueue_style('wd-fonts-header', locksmith_fonts_url($font_header_name, $locksmith_heading_font_weight_style, $locksmith_main_text_font_subsets), array(), '1.0.0');
  }
  // Enqueue navigation font
  if ($locksmith_navigation_font_familly != "default") {
    wp_enqueue_style('wd-fonts-navigation', locksmith_fonts_url($locksmith_navigation_font_familly, $locksmith_navigation_font_weight_style, $locksmith_navigation_text_font_subsets), array(), '1.0.0');
  }


  //________________________css______________________________
  wp_enqueue_style('owl-carousel', get_template_directory_uri() . "/stylesheets/owl.carousel.css");
  wp_enqueue_style('owl-theme', get_template_directory_uri() . "/stylesheets/owl.theme.css");
  wp_enqueue_style('animate', get_template_directory_uri() . "/stylesheets/animate.css");
  wp_enqueue_style('swiper', get_template_directory_uri() . "/stylesheets/swiper.min.css");
  wp_enqueue_style('font-awesome', get_template_directory_uri() . "/stylesheets/font-awesome/font-awesome.min.css");
  wp_enqueue_style('locksmith-app', get_template_directory_uri() . "/stylesheets/app.css");
  wp_enqueue_style('locksmith-woocommerce', get_template_directory_uri() . "/stylesheets/woocommerce.css");
  wp_enqueue_style('locksmith-custom-style', get_template_directory_uri() . '/style.css');

  //________________________js______________________________

  $locksmith_google_key = locksmith_get_option('google_map_key');
  if ($locksmith_google_key) {
    wp_enqueue_script('googlemaps', "https://maps.googleapis.com/maps/api/js?key=" . $locksmith_google_key, array('jquery'), '4.4.2', true);
  }
  wp_enqueue_script('foundation', get_template_directory_uri() . '/js/plugins/foundation.min.js', array('jquery'));
  wp_enqueue_script('owl-carousel', get_template_directory_uri() . '/js/plugins/owl_carousel.min.js', array('jquery'));
  wp_enqueue_script('swiper', get_template_directory_uri() . '/js/plugins/swiper.min.js', array('jquery'));
  wp_enqueue_script('counter', get_template_directory_uri() . '/js/plugins/counter.min.js', array('jquery'));
  wp_enqueue_script('is-mobile', get_template_directory_uri() . '/js/plugins/is_mobile.min.js', array('jquery'));
  wp_enqueue_script('smoothscroll', get_template_directory_uri() . '/js/plugins/smoothscroll.min.js', array('jquery'));
  wp_enqueue_script('appear', get_template_directory_uri() . '/js/plugins/appear.min.js', array('jquery'));
  wp_enqueue_script('waypoints', get_template_directory_uri() . '/js/plugins/waypoints.min.js', array('jquery'));
  wp_enqueue_script('locksmith-shortcodes', get_template_directory_uri() . "/js/shortcode/script-shortcodes.js", array('jquery'));
  wp_enqueue_script('parallax', get_template_directory_uri() . '/js/plugins/parallax.min.js', array('jquery'));
  wp_enqueue_script('isotope', get_template_directory_uri() . '/js/plugins/isotope.min.js', array('jquery'));
  wp_enqueue_script('modernizr', get_template_directory_uri() . '/js/plugins/modernizr.min.js', array('jquery'));
  wp_enqueue_script('locksmith-wd_owlcarousel', get_template_directory_uri() . "/js/wd_owlcarousel.js", array('jquery'));
  wp_enqueue_script('locksmith-scripts', get_template_directory_uri() . '/js/scripts.js', array('jquery'));
  if (is_singular() && get_option('thread_comments'))
    wp_enqueue_script('comment-reply');

  //________________________inline style______________________________
  wp_enqueue_style('locksmith_inline_style', get_template_directory_uri() . '/inc/custom-style.php');
  include_once(get_template_directory() . '/inc/custom-style.php');
  wp_add_inline_style('locksmith_inline_style', $locksmith_custom_css);
}

add_action('wp_enqueue_scripts', 'locksmith_load_js_css_file');


// initialize options
if (!function_exists('locksmith_initialize_options')) {
  function locksmith_initialize_options() {
    $options_arrays = array();
    $options_arrays = get_option("locksmith_options_array");
    if (!$options_arrays) {

      $options_array = array(

        'locksmith_primary_color' => "",
        'locksmith_secondary_color' => "",
        'locksmith_logo_path' => "",
        'locksmith_menu_layout' => "",
        'locksmith_favicon_icon_path' => "",
        'locksmith_menu_style' => "",
        'locksmith_facebook' => "",
        'locksmith_twitter' => "",
        'locksmith_google_plus' => "",
        'locksmith_body_font_familly' => "",
        'locksmith_body_font_weight' => "",
        'locksmith_main-text-font-subsets' => "",
        'locksmith_head_font_familly' => "",
        'locksmith_heading-font-weight-style' => "",
        'locksmith_heading-text-font-subsets' => "",
        'locksmith_navigation_font_familly' => "",
        'locksmith_navigation-font-weight-style' => "",
        'locksmith_navigation-text-font-subsets' => "",
        "locksmith_theme_custom_css" => "",
        'locksmith_theme_custom_js' => "",
        'locksmith_footer_columns' => "",
        'locksmith_nav_bg_color' => '',
        'locksmith_copyright' => "",
      );
      update_option("locksmith_options_array", $options_array);
    }
  }
}


// get options value
if (!function_exists('locksmith_get_option')) {
  function locksmith_get_option($locksmith_option_key, $locksmith_option_default_value = null) {
    locksmith_initialize_options();
    $options_array = get_option("locksmith_options_array");
    $locksmith_meta_value = "";

    // for demo purpose
    if (function_exists("wd_custom_options")) {
      $options_array = wd_custom_options($options_array);
    }

    if (array_key_exists($locksmith_option_key, $options_array)) {
      if (isset($options_array[$locksmith_option_key]) && !empty($options_array[$locksmith_option_key])) {
        $locksmith_meta_value = esc_attr($options_array[$locksmith_option_key]);
      }

      if ($locksmith_meta_value == "") {
        $locksmith_meta_value = $locksmith_option_default_value;
      }
    }

    return $locksmith_meta_value;
  }
}

// get options value
if (!function_exists('locksmith_save_option')) {
  function locksmith_save_option($locksmith_option_key, $locksmith_option_value) {
    $options_array = get_option("locksmith_options_array");
    $options_array[$locksmith_option_key] = $locksmith_option_value;
    update_option("locksmith_options_array", $options_array);
  }
}


/*---------wooocomerce---------*/
//Reposition WooCommerce breadcrumb 
function locksmith_woocommerce_remove_breadcrumb() {
  remove_action(
    'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
}

add_action(
  'woocommerce_before_main_content', 'locksmith_woocommerce_remove_breadcrumb'
);

function locksmith_woocommerce_custom_breadcrumb() {
  woocommerce_breadcrumb();
}

add_action('woo_custom_breadcrumb', 'locksmith_woocommerce_custom_breadcrumb');


// Ensure cart contents update when products are added to the cart via AJAX (place the following in functions.php)
add_filter('woocommerce_add_to_cart_fragments', 'locksmith_woocommerce_header_add_to_cart_fragment');

function locksmith_woocommerce_header_add_to_cart_fragment($fragments) {
  ob_start();
  ?>
  <a class="cart-contents" href="<?php echo WC()->cart->get_cart_url(); ?>"
     title="<?php echo esc_attr__('View your shopping cart', 'locksmith'); ?>"><?php echo sprintf(_n('%d item', '%d items', WC()->cart->cart_contents_count, 'locksmith'), WC()->cart->cart_contents_count); ?>
    - <?php echo WC()->cart->get_cart_total(); ?></a>
  <?php

  $fragments['a.cart-contents'] = ob_get_clean();

  return $fragments;
}


function locksmith_theme_custom_js() { ?>
  <script type="text/javascript">
    <?php echo esc_js(locksmith_get_option('locksmith_theme_custom_js')) ?>
  </script>
  <?php
}

add_action('wp_footer', 'locksmith_theme_custom_js');

if (!class_exists('portfolio_cats')) {
  class portfolio_cats {
    function return_cat_list($taxonomy = '') {
      $args = array(
        'type' => 'post',
        'hide_empty' => 0
      );

      $output = array();

      $args['taxonomy'] = $taxonomy;
      $categories = get_categories($args);

      if (!empty($categories) && is_array($categories)) {
        foreach ($categories as $category) {
          if (is_object($category)) {
            $output[$category->name] = $category->slug;
          }
        }
      }

      return $output;
    }
  }
}