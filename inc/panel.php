<?php


/*///////////////////////////////// Register Panel Scripts and Styles /////////////////////////////////////////*/
function locksmith_admin_register($hook) {

  wp_register_script('wd-admin-main', get_template_directory_uri() . '/inc/js/script.js', array('jquery',
    'jquery-ui-core',
    'jquery-ui-widget',
    'jquery-ui-mouse',
    'jquery-ui-tabs',
    'jquery-ui-droppable',
    'jquery-ui-sortable'), false, false);
if($hook == 'appearance_page_locksmith-theme-option') {
  wp_register_script('wd-panel-scripts', get_template_directory_uri() . '/inc/js/panel-scripts.js', array('jquery',
      'jquery-ui-core',
      'jquery-ui-widget',
      'jquery-ui-mouse',
      'jquery-ui-tabs',
      'jquery-ui-droppable',
      'jquery-ui-sortable'), false, false);
}

  wp_register_style('themify-icons', get_template_directory_uri() . '/inc/themify-icons.css', array(), '20120208', 'all');
  wp_register_style('wd-style', get_template_directory_uri() . '/inc/css/style.css', array(), '20120208', 'all');

  $font_body_name = locksmith_get_option('locksmith_body_font_familly', 'Open Sans');
  $locksmith_font_weight_style = locksmith_get_option('locksmith_font-weight-style', '400');
  $locksmith_main_text_font_subsets = locksmith_get_option('locksmith_main-text-font-subsets', 'latin');

  $font_header_name = locksmith_get_option('locksmith_head_font_familly', 'Raleway');
  $locksmith_heading_font_weight_style = locksmith_get_option('locksmith_heading-font-weight-style', '400');
  $locksmith_heading_text_font_subsets = locksmith_get_option('locksmith_heading-text-font-subsets', 'latin');

  $locksmith_navigation_font_familly = locksmith_get_option('locksmith_navigation_font_familly', 'Raleway');
  $locksmith_navigation_font_weight_style = locksmith_get_option('locksmith_navigation-font-weight-style', '400');
  $locksmith_navigation_text_font_subsets = locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin');
  $locksmith_protocol = is_ssl() ? 'https' : 'http';


  wp_register_style('wd-google-fonts-body', locksmith_fonts_url($font_body_name , $locksmith_font_weight_style , $locksmith_main_text_font_subsets ), false, NULL, 'all');
  wp_register_style('wd-google-fonts-heading', locksmith_fonts_url( $font_header_name , $locksmith_heading_font_weight_style , $locksmith_heading_text_font_subsets ), false, NULL, 'all');
  wp_register_style('wd-google-fonts-navigation', locksmith_fonts_url( $locksmith_navigation_font_familly , $locksmith_navigation_font_weight_style , $locksmith_navigation_text_font_subsets ), false, NULL, 'all');

  wp_register_style('wd-google-fonts', locksmith_fonts_url( $font_body_name , $locksmith_font_weight_style , $locksmith_main_text_font_subsets ), false, NULL, 'all');

  if (isset($_GET['page']) && $_GET['page'] == 'option panel') {


  }
  wp_enqueue_script('wd-admin-main');
  wp_enqueue_script('wd-panel-scripts');
    wp_enqueue_script('wd-admin-import');
  wp_enqueue_style('themify-icons');
  wp_enqueue_style('wd-style');
  wp_enqueue_style('wd-google-fonts');
  wp_enqueue_style('wd-google-fonts-body');
  wp_enqueue_style('wd-google-fonts-heading');
  wp_enqueue_style('wd-google-fonts-navigation');

}

add_action('admin_enqueue_scripts', 'locksmith_admin_register');


if (!function_exists('locksmith_load_color_picker')) {
  add_action('load-widgets.php', 'locksmith_load_color_picker');
  function locksmith_load_color_picker() {
    wp_enqueue_style('wp-color-picker');
    wp_enqueue_script('wp-color-picker');
  }
}


/*///////////////////////////////// Theme Options /////////////////////////////////////////*/
if (!function_exists('locksmith_panel_option')) {
  add_action('admin_menu', 'locksmith_panel_option');
  function locksmith_panel_option() {


    add_theme_page('Locksmith Theme Options', 'Locksmith Theme Options', 'edit_theme_options', 'locksmith-theme-option', 'locksmith_theme_option');
    if (class_exists ('locksmith_Import')) {
        add_theme_page ('Import Demo Content', 'Import Demo Content', 'edit_theme_options', 'locksmith-demo-content', 'locksmith_import_demo');
    }

  }
}


if (!function_exists('locksmith_theme_option')) {
  function locksmith_theme_option() {

    wp_enqueue_media();


    wp_enqueue_script('wp-color-picker');
    wp_enqueue_style('wp-color-picker');


    wp_enqueue_script('colorpick', get_template_directory_uri() . "/js/bootstrap-colorpicker.min.js", array('jquery'));
    wp_enqueue_style('colorpick', get_template_directory_uri() . "/stylesheets/bootstrap-colorpicker.min.css");


    if (!empty($_POST)) {

      $locksmith_allowed_html_array = array('a' => array('href' => array(),
        'title' => array()),
        'br' => array(),
        'em' => array(),
        'strong' => array(),);

      //-------------------General Setting-------------
      locksmith_save_option('locksmith_logo_path', esc_attr($_POST['locksmith_logo_path']));
      locksmith_save_option('google_map_key', esc_attr($_POST['wd_google_map_key']));

      locksmith_save_option('locksmith_bg_single_post_path', esc_attr($_POST['locksmith_bg_single_post_path']));
      //-------------------Color Setting-------------
      locksmith_save_option('locksmith_primary_color', esc_attr($_POST['locksmith_primary_color']));
      locksmith_save_option('locksmith_secondary_color', esc_attr($_POST['locksmith_secondary_color']));
      locksmith_save_option('locksmith_nav_bg_color', esc_attr($_POST['locksmith_nav_bg_color']));
      locksmith_save_option('locksmith_nav_color', esc_attr($_POST['locksmith_nav_color']));
      locksmith_save_option('locksmith_nav_hover_color', esc_attr($_POST['locksmith_nav_hover_color']));
      locksmith_save_option('navigation_bg_color_sticky', esc_attr($_POST['navigation_bg_color_sticky']));
      locksmith_save_option('navigation_color_sticky', esc_attr($_POST['navigation_color_sticky']));
      locksmith_save_option('navigation_color_hover_sticky', esc_attr($_POST['navigation_color_hover_sticky']));

      //-------------------Social Icon-------------
      locksmith_save_option('locksmith_show_adress_bar', esc_attr($_POST['locksmith_show_adress_bar']));
      locksmith_save_option('locksmith_twitter', esc_attr($_POST['locksmith_twitter']));
      locksmith_save_option('locksmith_facebook', esc_attr($_POST['locksmith_facebook']));
      locksmith_save_option('locksmith_google_plus', esc_attr($_POST['locksmith_google_plus']));
      locksmith_save_option('locksmith_phone', str_replace("\\", "",$_POST['locksmith_phone']));
      //-------------------Fonts Setting ---------------

      //------------------Custom css & js ---------------
      locksmith_save_option('locksmith_theme_custom_css', str_replace("\\", "", $_POST['locksmith_theme_custom_css']));
      locksmith_save_option('locksmith_theme_custom_js', str_replace("\\", "", $_POST['locksmith_theme_custom_js']));

      //-------------------Footer Setting-------------

      locksmith_save_option('locksmith_footer_columns', esc_attr($_POST['locksmith_footer_columns']));
      locksmith_save_option('locksmith_footer_bg_path', esc_attr($_POST['locksmith_footer_bg_path']));
      locksmith_save_option('locksmith_copyright', wp_kses($_POST['locksmith_copyright'], $locksmith_allowed_html_array));

      locksmith_save_option('locksmith_body_font_familly', esc_attr($_POST['locksmith_body_font_familly']));
      locksmith_save_option('locksmith_font-weight-style', esc_attr($_POST['locksmith_font-weight-style']));
      locksmith_save_option('locksmith_main-text-font-subsets', esc_attr($_POST['locksmith_main-text-font-subsets']));
      locksmith_save_option('locksmith_text-transform', esc_attr($_POST['locksmith_text-transform']));
      locksmith_save_option('locksmith_body-font-size', esc_attr($_POST['locksmith_body-font-size']));


      locksmith_save_option('locksmith_head_font_familly', esc_attr($_POST['locksmith_head_font_familly']));
      locksmith_save_option('locksmith_heading-font-weight-style', esc_attr($_POST['locksmith_heading-font-weight-style']));
      locksmith_save_option('locksmith_heading-text-font-subsets', esc_attr($_POST['locksmith_heading-text-font-subsets']));
      locksmith_save_option('locksmith_heading-transform', esc_attr($_POST['locksmith_heading-transform']));

      locksmith_save_option('locksmith_navigation_font_familly', esc_attr($_POST['locksmith_navigation_font_familly']));
      locksmith_save_option('locksmith_navigation-font-weight-style', esc_attr($_POST['locksmith_navigation-font-weight-style']));
      locksmith_save_option('locksmith_navigation-text-font-subsets', esc_attr($_POST['locksmith_navigation-text-font-subsets']));
      locksmith_save_option('locksmith_navigation-transform', esc_attr($_POST['locksmith_navigation-transform']));
      locksmith_save_option('locksmith_navigation-font-size', esc_attr($_POST['locksmith_navigation-font-size']));

      //menu layout
      locksmith_save_option('locksmith_menu_layout', esc_attr($_POST['locksmith_menu_layout']));


    } ?>


    <?php if (!empty($_POST)): ?>
      <div id="message" class="updated fade">
        <p> <?php echo esc_html__('Configuration updated!!', 'locksmith'); ?> </p>
      </div>
    <?php endif; ?>


    
    <div class="wd-cpanel">
      <form id="wd-Panel" method="POST" action="">
        <div id="tabs" class="ui-tabs-vertical ui-helper-clearfix">
            <ul class="ui-tabs-nav ui-corner-all ui-helper-reset ui-helper-clearfix ui-widget-header" role="tablist">
                <div class="panel-logo">
                  <h2>locksmith Theme Options</h2><span> 3.7</span>
                </div>
                <li role="tab" class="ui-tabs-tab ui-corner-top ui-state-default ui-tab ui-tabs-active ui-state-active" aria-controls="GeneralSettings" aria-labelledby="ui-id-1" aria-selected="true" aria-expanded="true">
                  <a href="#GeneralSettings" role="presentation" tabindex="-1" class="ui-tabs-anchor" id="ui-id-1"><?php echo esc_html__('General Settings', 'locksmith'); ?></a>
                </li>
                <li role="tab" class="ui-tabs-tab ui-corner-top ui-state-default ui-tab" aria-controls="topbar" aria-labelledby="ui-id-2" aria-selected="false" aria-expanded="false">
                  <a href="#topbar" role="presentation" tabindex="-1" class="ui-tabs-anchor" id="ui-id-2"><?php echo esc_html__('Social Icons', 'locksmith'); ?></a>
                </li>

                <li role="tab" class="ui-tabs-tab ui-corner-top ui-state-default ui-tab" aria-controls="ColorsSettings" aria-labelledby="ui-id-4" aria-selected="false" aria-expanded="false">
                  <a href="#ColorsSettings" role="presentation" tabindex="-1" class="ui-tabs-anchor" id="ui-id-4"><?php echo esc_html__('Colors Setting', 'locksmith'); ?></a>
                </li>

                <li role="tab" class="ui-tabs-tab ui-corner-top ui-state-default ui-tab" aria-controls="FontsSettings" aria-labelledby="ui-id-5" aria-selected="false" aria-expanded="false">
                  <a href="#FontsSettings" role="presentation" tabindex="-1" class="ui-tabs-anchor" id="ui-id-5"><?php echo esc_html__('Fonts Settings', 'locksmith'); ?></a>
                </li>
                <li role="tab" class="ui-tabs-tab ui-corner-top ui-state-default ui-tab" aria-controls="customcssandjs" aria-labelledby="ui-id-6" aria-selected="false" aria-expanded="false">
                  <a href="#customcssandjs" role="presentation" tabindex="-1" class="ui-tabs-anchor" id="ui-id-6"><?php echo esc_html__('Custom css & js', 'locksmith'); ?></a>
                </li>
                <li role="tab" class="ui-tabs-tab ui-corner-top ui-state-default ui-tab" aria-controls="FooterSettings" aria-labelledby="ui-id-7" aria-selected="false" aria-expanded="false">
                  <a href="#FooterSettings" role="presentation" tabindex="-1" class="ui-tabs-anchor" id="ui-id-7"><?php echo esc_html__('Footer Settings', 'locksmith'); ?></a>
                </li>
                <li role="tab" class="ui-tabs-tab ui-corner-top ui-state-default ui-tab" aria-controls="importer" aria-labelledby="ui-id-7" aria-selected="false" aria-expanded="false">
                  <a href="#importer" role="presentation" tabindex="-1" class="ui-tabs-anchor" id="ui-id-8">Demos Importer</a>
                </li>
              </ul>
          
          <!-- Tab GeneralSettings --->
          <div id="GeneralSettings" class="ui-tabs-panel ui-corner-bottom ui-widget-content" aria-labelledby="ui-id-1" role="tabpanel" aria-hidden="false">
            <table class="form-table">
              <tbody>
                <tr>
                  <td>
                    <!-- Tabs title ------>
                    <div class="groups_tabs">
                      <ul class="g_tab">
                        <li data-tab="GeneralSettings_tab" class="current">
                          <h3>General Settings</h3>
                        </li>
                      </ul>
                    </div>
                    <!-- Tabs content ------>
                    <!-- General Settings --->
                    <div id="GeneralSettings_tab" class="tab-content current">
                      <ul class="assets_options">

                        <li class="imgset">
                          <div class="title-option">
                            <label><?php echo esc_html__('Logo link', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <?php
                                    $locksmith_logo_path = locksmith_get_option('locksmith_logo_path', '');
                                    if (!empty($locksmith_logo_path)): ?>
                                      <img src="<?php print esc_url($locksmith_logo_path); ?>"
                                           style="max-height: 70px;"/> <?php endif;
                                ?>
                                <input type="hidden" name="locksmith_logo_path" id="locksmith_logo_path" value="<?php print esc_attr($locksmith_logo_path) ?>"/>
                                <input class="button add_image" name="_unique_name_button" id="locksmith_upload_btn"  value="<?php echo esc_attr__('Upload', 'locksmith') ?>"/>
                          </div>
                        </li>
                        <li class="imgset">
                          <div class="title-option">
                            <label><?php echo esc_html__('Background Title Bar for Single Post', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <?php $locksmith_bg_single_post_path = locksmith_get_option('locksmith_bg_single_post_path', ''); 
                              if (!empty($locksmith_bg_single_post_path)): ?>
                               <img src="<?php print esc_url($locksmith_bg_single_post_path); ?>" style="max-height: 40px;"/> <?php endif;
                          ?>
                            <input type="hidden" name="locksmith_bg_single_post_path" id="locksmith_bg_single_post_path" value="<?php print esc_attr($locksmith_bg_single_post_path) ?>"/>
                            <input class="button add_image" name="_unique_name_button_single_post"  id="locksmith_upload_single_post" value="<?php echo esc_attr__('Upload', 'locksmith') ?>"/>
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Header Layout', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                              <select name="locksmith_menu_layout" id="locksmith_menu_layout">
                                <option
                                  value="1" <?php if (locksmith_get_option('locksmith_menu_layout') == '1')
                                  print 'selected'; ?>>Layout 1
                                </option>
                                <option
                                  value="2" <?php if (locksmith_get_option('locksmith_menu_layout') == '2')
                                  print 'selected'; ?>>Layout 2
                                </option>
                              </select>
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Google Maps Key', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                            <?php  $locksmith_google_key = locksmith_get_option('google_map_key');  ?>
                              <input type="text" name="wd_google_map_key"  value="<?php echo esc_attr($locksmith_google_key) ?>"  id="wd_google_map_key" class=""/>
                              <label for="wd_google_map_key"></label>
                          </div>
                        </li>
                      </ul>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          
          <!-- TopBar --->
          <div id="topbar" class="ui-tabs-panel ui-corner-bottom ui-widget-content" aria-labelledby="ui-id-2" role="tabpanel" aria-hidden="false">
            <table class="form-table">
              <tbody>
                <tr>
                  <td>
                    <!-- Tabs title ------>
                    <div class="groups_tabs">
                      <ul class="g_tab">
                        <li data-tab="socialSettings_tab" class="current">
                          <h3>General Settings</h3>
                        </li>
                      </ul>
                    </div>
                    <!-- Tabs content ------>
                    <!-- General Settings --->
                    <div id="socialSettings_tab" class="tab-content current">
                      <ul class="assets_options">
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Show Adress Bar', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                            <input type="checkbox" <?php if (locksmith_get_option('locksmith_show_adress_bar') == '1') print 'checked'; ?>  name="locksmith_show_adress_bar" value="1" id="locksmith_show_adress_bar" class="cmn-toggle cmn-toggle-round"/>
                            <label for="locksmith_show_adress_bar"></label>
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('facebook', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                            <input type="text" name="locksmith_facebook" placeholder="<?php echo esc_attr__('Your Facebook page link', 'locksmith') ?>"  value="<?php echo esc_attr(locksmith_get_option('locksmith_facebook', '')); ?>">
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Twitter', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <input type="text" name="locksmith_twitter"  placeholder="<?php echo esc_attr__('Your Twitter page link', 'locksmith') ?>" value="<?php echo esc_attr(locksmith_get_option('locksmith_twitter', '')); ?>">
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('LinkedIn', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <input type="text" name="locksmith_google_plus" placeholder="<?php echo esc_attr__('Your LinkedIn page link', 'locksmith') ?>" value="<?php echo esc_attr(locksmith_get_option('locksmith_google_plus', '')); ?>">
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Phone Number', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <input type="text" name="locksmith_phone"  placeholder="<?php echo esc_attr__('Your Phone Number', 'locksmith') ?>"  value="<?php echo esc_attr(locksmith_get_option('locksmith_phone', '')); ?>">
                          </div>
                        </li>
                       
                      </ul>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

           <!-- Tab ColorsSettings --->
           <div id="ColorsSettings" class="ui-tabs-panel ui-corner-bottom ui-widget-content" aria-labelledby="ui-id-3" role="tabpanel" aria-hidden="false">
            <table class="form-table">
              <tbody>
                <tr>
                  <td>
                    <!-- Tabs title ------>
                    <div class="groups_tabs">
                      <ul class="g_tab">
                        <li data-tab="GeneralSettings_tab" class="current">
                          <h3>General Settings</h3>
                        </li>
                      </ul>
                    </div>
                    <!-- Tabs content ------>
                    <!-- General Settings --->
                    <div id="GeneralSettings_tab" class="tab-content current">
                      <ul class="assets_options">

                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Primary Color', 'flooring'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <?php $locksmith_primary_color = locksmith_get_option('locksmith_primary_color', '');
                              ?>
                              <input name="locksmith_primary_color" class="wd-color-picker color-picker"  type="text" value="<?php print esc_attr($locksmith_primary_color); ?>" data-default-color="#83CA13">
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Secondary Color:', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <?php $locksmith_secondary_color = locksmith_get_option('locksmith_secondary_color', '');
                            ?>
                            <input name="locksmith_secondary_color" class="wd-color-picker color-picker"  type="text" value="<?php print esc_attr($locksmith_secondary_color); ?>" data-default-color="#2098D1">
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Navigation background Color:', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <?php $locksmith_nav_bg_color = locksmith_get_option('locksmith_nav_bg_color', '');
                              ?>
                              <input name="locksmith_nav_bg_color" class="wd-color-picker color-picker"  type="text"  value="<?php print esc_attr($locksmith_nav_bg_color); ?>"  data-default-color="rgba(255,255,255,0.45)">
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Menu Color:', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <?php $locksmith_nav_color = locksmith_get_option('locksmith_nav_color', '');
                              ?>
                              <input name="locksmith_nav_color" class="wd-color-picker color-picker"  type="text"  value="<?php print esc_attr($locksmith_nav_color); ?>" data-default-color="#83CA13">
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Menu Active/Hover Color:', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <?php $locksmith_nav_hover_color = locksmith_get_option('locksmith_nav_hover_color', '');
                              ?>
                              <input name="locksmith_nav_hover_color" class="wd-color-picker color-picker"  type="text"    value="<?php print esc_attr($locksmith_nav_hover_color); ?>"   data-default-color="#FECB18">
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Navigation (sticky) background color', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <?php $navigation_bg_color_sticky = locksmith_get_option('navigation_bg_color_sticky'); ?>
                              <input name="navigation_bg_color_sticky" class="wd-color-picker color-picker"  type="text" value="<?php print esc_attr($navigation_bg_color_sticky); ?>" data-default-color="#C0392B">
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Sticky Menu Color', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <?php $navigation_color_sticky = locksmith_get_option('navigation_color_sticky'); ?>
                                <input name="navigation_color_sticky" class="wd-color-picker color-picker"  type="text" value="<?php print esc_attr($navigation_color_sticky); ?>" data-default-color="#FECB18">
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Sticky Active/Hover Color', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <?php $navigation_color_hover_sticky = locksmith_get_option('navigation_color_hover_sticky'); ?>
                              <input name="navigation_color_hover_sticky" class="wd-color-picker color-picker"  type="text"  value="<?php print esc_attr($navigation_color_hover_sticky); ?>"  data-default-color="#C0392B">
                          </div>
                        </li>
                      </ul>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          
          <!---------------------------------- General Setting ------------------------>

          <!---------------------------------- Social Icon ------------------------>
          <!-- Tab FontsSettings --->
          <div id="FontsSettings" class="ui-tabs-panel ui-corner-bottom ui-widget-content" aria-labelledby="ui-id-5" role="tabpanel" aria-hidden="false">
            <table class="form-table">
              <tbody>
                <tr>
                  <td>
                    <!-- Tabs title ------>
                    <div class="groups_tabs">
                      <ul class="g_tab">
                        <li data-tab="mainfont_tab" class="current">
                          <h3>Main text font</h3>
                        </li>
                        <li data-tab="headerfont_tab" class="">
                          <h3>Header text font</h3>
                        </li>
                        <li data-tab="navfont_tab" class="">
                          <h3>nav text font</h3>
                        </li>

                      </ul>

                      <!-- Tabs content ------>
                      <!-- General Settings --->
                      
                      <div id="mainfont_tab" class="tab-content current">
                      <?php
                  $locksmith_body_font_familly = locksmith_get_option('locksmith_body_font_familly', 'Open Sans');
                  $locksmith_fontArray = array('Abel',
                    'Abril Fatface',
                    'Aclonica',
                    'Actor',
                    'Adamina',
                    'Aguafina Script',
                    'Aladin',
                    'Aldrich',
                    'Alice',
                    'Alike Angular',
                    'Alike',
                    'Allan',
                    'Allerta Stencil',
                    'Allerta',
                    'Amaranth',
                    'Amatic SC',
                    'Andada',
                    'Andika',
                    'Annie Use Your Telescope',
                    'Anonymous Pro',
                    'Antic',
                    'Anton',
                    'Arapey',
                    'Architects Daughter',
                    'Arimo',
                    'Artifika',
                    'Arvo',
                    'Asset',
                    'Astloch',
                    'Atomic Age',
                    'Aubrey',
                    'Bangers',
                    'Bentham',
                    'Bevan',
                    'Bigshot One',
                    'Bitter',
                    'Black Ops One',
                    'Bowlby One SC',
                    'Bowlby One',
                    'Brawler',
                    'Bubblegum Sans',
                    'Buda',
                    'Butcherman Caps',
                    'Cabin Condensed',
                    'Cabin Sketch',
                    'Cabin',
                    'Cagliostro',
                    'Calligraffitti',
                    'Candal',
                    'Cantarell',
                    'Cardo',
                    'Carme',
                    'Carter One',
                    'Caudex',
                    'Cedarville Cursive',
                    'Changa One',
                    'Cherry Cream Soda',
                    'Chewy',
                    'Chicle',
                    'Chivo',
                    'Coda Caption',
                    'Coda',
                    'Comfortaa',
                    'Coming Soon',
                    'Contrail One',
                    'Convergence',
                    'Cookie',
                    'Copse',
                    'Corben',
                    'Cousine',
                    'Coustard',
                    'Covered By Your Grace',
                    'Crafty Girls',
                    'Creepster Caps',
                    'Crimson Text',
                    'Crushed',
                    'Cuprum',
                    'Damion',
                    'Dancing Script',
                    'Dawning of a New Day',
                    'Days One',
                    'Delius Swash Caps',
                    'Delius Unicase',
                    'Delius',
                    'Devonshire',
                    'Didact Gothic',
                    'Dorsa',
                    'Dr Sugiyama',
                    'Droid Sans Mono',
                    'Droid Sans',
                    'Droid Serif',
                    'EB Garamond',
                    'Eater Caps',
                    'Expletus Sans',
                    'Fanwood Text',
                    'Federant',
                    'Federo',
                    'Fjord One',
                    'Fondamento',
                    'Fontdiner Swanky',
                    'Forum',
                    'Francois One',
                    'Gentium Basic',
                    'Gentium Book Basic',
                    'Geo',
                    'Geostar Fill',
                    'Geostar',
                    'Give You Glory',
                    'Gloria Hallelujah',
                    'Goblin One',
                    'Gochi Hand',
                    'Goudy Bookletter 1911',
                    'Gravitas One',
                    'Gruppo',
                    'Hammersmith One',
                    'Herr Von Muellerhoff',
                    'Holtwood One SC',
                    'Homemade Apple',
                    'IM Fell DW Pica SC',
                    'IM Fell DW Pica',
                    'IM Fell Double Pica SC',
                    'IM Fell Double Pica',
                    'IM Fell English SC',
                    'IM Fell English',
                    'IM Fell French Canon SC',
                    'IM Fell French Canon',
                    'IM Fell Great Primer SC',
                    'IM Fell Great Primer',
                    'Iceland',
                    'Inconsolata',
                    'Indie Flower',
                    'Irish Grover',
                    'Istok Web',
                    'Jockey One',
                    'Josefin Sans',
                    'Josefin Slab',
                    'Judson',
                    'Julee',
                    'Jura',
                    'Just Another Hand',
                    'Just Me Again Down Here',
                    'Kameron',
                    'Kelly Slab',
                    'Kenia',
                    'Knewave',
                    'Kranky',
                    'Kreon',
                    'Kristi',
                    'La Belle Aurore',
                    'Lancelot',
                    'Lato',
                    'League Script',
                    'Leckerli One',
                    'Lekton',
                    'Lemon',
                    'Limelight',
                    'Linden Hill',
                    'Lobster Two',
                    'Lobster',
                    'Lora',
                    'Love Ya Like A Sister',
                    'Loved by the King',
                    'Luckiest Guy',
                    'Maiden Orange',
                    'Mako',
                    'Marck Script',
                    'Marvel',
                    'Mate SC',
                    'Mate',
                    'Maven Pro',
                    'Meddon',
                    'MedievalSharp',
                    'Megrim',
                    'Merienda One',
                    'Merriweather',
                    'Metrophobic',
                    'Michroma',
                    'Miltonian Tattoo',
                    'Miltonian',
                    'Miss Fajardose',
                    'Miss Saint Delafield',
                    'Modern Antiqua',
                    'Molengo',
                    'Monofett',
                    'Monoton',
                    'Monsieur La Doulaise',
                    'Montez',
                    'Mountains of Christmas',
                    'Mr Bedford',
                    'Mr Dafoe',
                    'Mr De Haviland',
                    'Mrs Sheppards',
                    'Muli',
                    'Neucha',
                    'Neuton',
                    'News Cycle',
                    'Niconne',
                    'Nixie One',
                    'Nobile',
                    'Nosifer Caps',
                    'Nothing You Could Do',
                    'Nova Cut',
                    'Nova Flat',
                    'Nova Mono',
                    'Nova Oval',
                    'Nova Round',
                    'Nova Script',
                    'Nova Slim',
                    'Nova Square',
                    'Numans',
                    'Nunito',
                    'Old Standard TT',
                    'Open Sans Condensed',
                    'Open Sans',
                    'Orbitron',
                    'Oswald',
                    'Over the Rainbow',
                    'Ovo',
                    'PT Sans Caption',
                    'PT Sans Narrow',
                    'PT Sans',
                    'PT Serif Caption',
                    'PT Serif',
                    'Pacifico',
                    'Passero One',
                    'Patrick Hand',
                    'Paytone One',
                    'Permanent Marker',
                    'Petrona',
                    'Philosopher',
                    'Piedra',
                    'Pinyon Script',
                    'Play',
                    'Playfair Display',
                    'Podkova',
                    'Poller One',
                    'Poly',
                    'Pompiere',
                    'Prata',
                    'Prociono',
                    'Puritan',
                    'Quattrocento Sans',
                    'Quattrocento',
                    'Questrial',
                    'Quicksand',
                    'Radley',
                    'Raleway',
                    'Rammetto One',
                    'Rancho',
                    'Rationale',
                    'Redressed',
                    'Reenie Beanie',
                    'Ribeye Marrow',
                    'Ribeye',
                    'Righteous',
                    'Rochester',
                    'Rock Salt',
                    'Rokkitt',
                    'Rosario',
                    'Ruslan Display',
                    'Salsa',
                    'Sancreek',
                    'Sansita One',
                    'Satisfy',
                    'Schoolbell',
                    'Shadows Into Light',
                    'Shanti',
                    'Short Stack',
                    'Sigmar One',
                    'Signika Negative',
                    'Signika',
                    'Six Caps',
                    'Slackey',
                    'Smokum',
                    'Smythe',
                    'Sniglet',
                    'Snippet',
                    'Sorts Mill Goudy',
                    'Special Elite',
                    'Spinnaker',
                    'Spirax',
                    'Stardos Stencil',
                    'Sue Ellen Francisco',
                    'Sunshiney',
                    'Supermercado One',
                    'Swanky and Moo Moo',
                    'Syncopate',
                    'Tangerine',
                    'Tenor Sans',
                    'Terminal Dosis',
                    'The Girl Next Door',
                    'Tienne',
                    'Tinos',
                    'Titillium Web',
                    'Tulpen One',
                    'Ubuntu Condensed',
                    'Ubuntu Mono',
                    'Ubuntu',
                    'Ultra',
                    'UnifrakturCook',
                    'UnifrakturMaguntia',
                    'Unkempt',
                    'Unlock',
                    'Unna',
                    'VT323',
                    'Varela Round',
                    'Varela',
                    'Vast Shadow',
                    'Vibur',
                    'Vidaloka',
                    'Volkhov',
                    'Vollkorn',
                    'Voltaire',
                    'Waiting for the Sunrise',
                    'Wallpoet',
                    'Walter Turncoat',
                    'Wire One',
                    'Yanone Kaffeesatz',
                    'Yellowtail',
                    'Yeseva One',
                    'Zeyada',
                    'Montserrat');
                  ?>
                        <ul class="assets_options">

                          <li>
                            <div class="title-option">
                              <label><?php esc_html__('Font family :', 'locksmith') ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                                  <select name="locksmith_body_font_familly"
                                      id="locksmith_body_font_familly" class="font_familly">
                                <option
                                  value="default"><?php esc_html__('Default', 'locksmith') ?></option>
                                <?php foreach ($locksmith_fontArray as $pititablo) {
                                  $font_name = $pititablo;
                                  ?>
                                  <option
                                    value="<?php echo esc_attr($pititablo) ?>" <?php if (locksmith_get_option('locksmith_body_font_familly', 'Open Sans') == $font_name)
                                    echo "selected='selected'" ?> ><?php echo esc_attr($pititablo) ?></option>
                                <?php } ?>
                              </select>
                            </div>
                          </li>
                          <li>
                            <div class="title-option">
                              <label><?php esc_html__('Font weight and style :', 'locksmith') ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                                  <select name="locksmith_font-weight-style"
                                      id="locksmith_font-weight-style" class="font_weight">
                                <option
                                  value="400" <?php if (locksmith_get_option('locksmith_font-weight-style', '400') == 400) {
                                  echo 'selected';
                                } ?>><?php echo esc_html__('Normal 400', 'locksmith') ?></option>
                                <option
                                  value="300" <?php if (locksmith_get_option('locksmith_font-weight-style', '300') == 300) {
                                  echo 'selected';
                                } ?>><?php echo esc_html__('Light 300', 'locksmith') ?></option>
                                <option
                                  value="600" <?php if (locksmith_get_option('locksmith_font-weight-style', '600') == 600) {
                                  echo 'selected';
                                } ?>><?php echo esc_html__('Semi-bold 600', 'locksmith') ?></option>
                                <option
                                  value="700" <?php if (locksmith_get_option('locksmith_font-weight-style', '700') == 700) {
                                  echo 'selected';
                                } ?>><?php echo esc_html__('Bold 700', 'locksmith') ?></option>
                                <option
                                  value="800" <?php if (locksmith_get_option('locksmith_font-weight-style', '800') == 800) {
                                  echo 'selected';
                                } ?>><?php echo esc_html__('Extra-Bold 800', 'locksmith') ?></option>
                              </select>
                            </div>
                          </li>
                          <li>
                            <div class="title-option">
                              <label><?php echo esc_html__('Text Transform', 'locksmith') ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                                  <select name="locksmith_text-transform" id="locksmith_text-transform"
                                      class="text_transform">
                                <option
                                  value="none" <?php if (locksmith_get_option('locksmith_text-transform', 'none') == 'none') {
                                  echo 'selected';
                                } ?>><?php echo esc_html__('Normal', 'locksmith') ?></option>
                                <option
                                  value="uppercase" <?php if (locksmith_get_option('locksmith_text-transform', 'none') == 'uppercase') {
                                  echo 'selected';
                                } ?>><?php echo esc_html__('UPPERCASE', 'locksmith') ?></option>
                                <option
                                  value="lowercase" <?php if (locksmith_get_option('locksmith_text-transform', 'none') == 'lowercase') {
                                  echo 'selected';
                                } ?>><?php echo esc_html__('lowercase', 'locksmith') ?></option>
                              </select>
                            </div>
                          </li>
                          <li>
                            <div class="title-option">
                              <label><?php echo esc_html__('Font size', 'locksmith') ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                            <?php $locksmith_body_font_size = locksmith_get_option('locksmith_body-font-size', '14');
                        $fontsizeArray = array('12', '14', '13', '15', '16', '17', '18', '19', '20', '22', '24', '26', '28', '30',  '32', '34', '36', '38', '40');
                        ?>
                        <select name="locksmith_body-font-size" id="locksmith_body-font-size"
                                class="text_size">
                          <option
                            value="default"><?php echo esc_html__('Default', 'locksmith') ?></option>
                          <?php foreach ($fontsizeArray as $font_size_item) {
                            $font_size = $font_size_item;
                            ?>
                            <option
                              value="<?php echo esc_attr($font_size_item) ?>" <?php if (locksmith_get_option('locksmith_body-font-size', '14') == $font_size)
                              echo "selected='selected'" ?> ><?php echo esc_attr($font_size_item) ?></option>
                          <?php } ?>
                        </select>
                            </div>
                          </li>
                          <li>
                            <div class="title-option">
                              <label><?php echo esc_html__('Font subsets', 'locksmith') ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                            <select id="locksmith_main-text-font-subsets"
                                name="locksmith_main-text-font-subsets" class="font_subsets">
                          <option
                            value="latin"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'latin') {
                            echo "selected";
                          } ?>>Latin
                          </option>
                          <option
                            value="cyrillic-ext"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'cyrillic-ext') {
                            echo "selected";
                          } ?>>Cyrillic Extended
                          </option>
                          <option
                            value="greek-ext"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'greek-ext') {
                            echo "selected";
                          } ?>>Greek Extended
                          </option>
                          <option
                            value="greek"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'greek') {
                            echo "selected";
                          } ?>>Greek
                          </option>
                          <option
                            value="vietnamese"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'vietnamese') {
                            echo "selected";
                          } ?>>Vietnamese
                          </option>
                          <option
                            value="latin-ext"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'latin-ext') {
                            echo "selected";
                          } ?>>Latin Extended
                          </option>
                          <option
                            value="cyrillic"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'cyrillic') {
                            echo "selected";
                          } ?>>Cyrillic
                          </option>
                        </select>
                            </div>
                          </li>
                          <li>
                            <div class="title-option">
                              <label></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                            </div>
                          </li>
                        </ul>
                      </div>
                      <div id="headerfont_tab" class="tab-content">
                        <ul class="assets_options">

                          <li>
                            <div class="title-option">
                              <label><?php echo esc_html__('Font family', 'locksmith'); ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                                  <select name="locksmith_head_font_familly"
                                      id="locksmith_head_font_familly" class="font_familly">
                                <option
                                  value="default"><?php echo esc_html__('Default', 'locksmith') ?></option>
                                <?php
                                $locksmith_head_font_familly = locksmith_get_option('locksmith_head_font_familly', 'Open Sans');
                                foreach ($locksmith_fontArray as $pititablo) {
                                  $font_name = $pititablo; ?>

                                  <option
                                    value="<?php echo esc_attr($font_name) ?>" <?php if ($locksmith_head_font_familly == $font_name)
                                    echo "selected='selected'" ?> ><?php echo esc_attr($font_name) ?></option>
                                <?php } ?>
                              </select>
                            </div>
                          </li>
                          <li>
                            <div class="title-option">
                              <label><?php echo esc_html__('Font weight and style', 'locksmith') ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                            <select name="locksmith_heading-font-weight-style"
                                id="locksmith_heading-font-weight-style" class="font_weight">
                          <option
                            value="400" <?php if (locksmith_get_option('locksmith_heading-font-weight-style', '700') == 400) {
                            echo 'selected';
                          } ?>>Normal 400
                          </option>
                          <option
                            value="300" <?php if (locksmith_get_option('locksmith_heading-font-weight-style', '700') == 300) {
                            echo 'selected';
                          } ?>>Light 300
                          </option>
                          <option
                            value="600" <?php if (locksmith_get_option('locksmith_heading-font-weight-style', '700') == 600) {
                            echo 'selected';
                          } ?>>Semi-bold 600
                          </option>
                          <option
                            value="700" <?php if (locksmith_get_option('locksmith_heading-font-weight-style', '700') == 700) {
                            echo 'selected';
                          } ?>>Bold 700
                          </option>
                          <option
                            value="800" <?php if (locksmith_get_option('locksmith_heading-font-weight-style', '700') == 800) {
                            echo 'selected';
                          } ?>>Extra-Bold 800
                          </option>
                        </select>
                            </div>
                          </li>
                          <li>
                            <div class="title-option">
                              <label><?php echo esc_html__('Text Transform', 'locksmith') ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                                  <select name="locksmith_heading-transform"
                                      id="locksmith_heading-transform" class="text_transform">
                                <option
                                  value="none" <?php if (locksmith_get_option('locksmith_text-transform', 'none') == 'none') {
                                  echo 'selected';
                                } ?>>Normal
                                </option>
                                <option
                                  value="uppercase" <?php if (locksmith_get_option('locksmith_text-transform', 'none') == 'uppercase') {
                                  echo 'selected';
                                } ?>>UPPERCASE
                                </option>
                                <option
                                  value="lowercase" <?php if (locksmith_get_option('locksmith_text-transform', 'none') == 'lowercase') {
                                  echo 'selected';
                                } ?>>lowercase
                                </option>
                              </select>
                            </div>
                          </li>
                          <li>
                            <div class="title-option">
                              <label><?php echo esc_html__('Font subsets ', 'locksmith') ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                            <select id="locksmith_heading-text-font-subsets"
                                name="locksmith_heading-text-font-subsets" class="font_subsets">
                          <option
                            value="latin"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'latin') {
                            echo "selected";
                          } ?>>Latin
                          </option>
                          <option
                            value="cyrillic-ext"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'cyrillic-ext') {
                            echo "selected";
                          } ?>>Cyrillic Extended
                          </option>
                          <option
                            value="greek-ext"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'greek-ext') {
                            echo "selected";
                          } ?>>Greek Extended
                          </option>
                          <option
                            value="greek"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'greek') {
                            echo "selected";
                          } ?>>Greek
                          </option>
                          <option
                            value="vietnamese"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'vietnamese') {
                            echo "selected";
                          } ?>>Vietnamese
                          </option>
                          <option
                            value="latin-ext"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'latin-ext') {
                            echo "selected";
                          } ?>>Latin Extended
                          </option>
                          <option
                            value="cyrillic"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'cyrillic') {
                            echo "selected";
                          } ?>>Cyrillic
                          </option>
                        </select>
                            </div>
                          </li>
                          
                        </ul>
                      </div>

                      <div id="navfont_tab" class="tab-content">
                        <ul class="assets_options">
                          <li>
                            <div class="title-option">
                              <label><?php echo esc_html__('Font family', 'locksmith') ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                                  <select name="locksmith_navigation_font_familly"
                                      id="locksmith_navigation_font_familly" class="font_familly">
                                <option
                                  value="default"><?php esc_html__('Default', 'locksmith'); ?></option>
                                <?php
                                $locksmith_navigation_font_familly = locksmith_get_option('locksmith_navigation_font_familly', 'Open Sans');
                                foreach ($locksmith_fontArray as $pititablo) {
                                  $font_name = $pititablo; ?>

                                  <option
                                    value="<?php echo esc_attr($font_name) ?>" <?php if (locksmith_get_option('locksmith_navigation_font_familly', 'Open Sans') == $font_name)
                                    echo "selected='selected'" ?> ><?php echo esc_attr($font_name) ?></option>
                                <?php } ?>
                              </select>
                            </div>
                          </li>
                          <li>
                            <div class="title-option">
                              <label><?php echo esc_html__('Font weight and style', 'locksmith') ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                            <select name="locksmith_navigation-font-weight-style"
                                id="locksmith_navigation-font-weight-style" class="font_weight">
                          <option
                            value="400" <?php if (locksmith_get_option('locksmith_navigation-font-weight-style', '400') == 400) {
                            echo 'selected';
                          } ?>>Normal 400
                          </option>
                          <option
                            value="300" <?php if (locksmith_get_option('locksmith_navigation-font-weight-style', '400') == 300) {
                            echo 'selected';
                          } ?>>Light 300
                          </option>
                          <option
                            value="600" <?php if (locksmith_get_option('locksmith_navigation-font-weight-style', '400') == 600) {
                            echo 'selected';
                          } ?>>Semi-bold 600
                          </option>
                          <option
                            value="700" <?php if (locksmith_get_option('locksmith_navigation-font-weight-style', '400') == 700) {
                            echo 'selected';
                          } ?>>Bold 700
                          </option>
                          <option
                            value="800" <?php if (locksmith_get_option('locksmith_navigation-font-weight-style', '400') == 800) {
                            echo 'selected';
                          } ?>>Extra-Bold 800
                          </option>
                        </select>
                            </div>
                          </li>
                          <li>
                            <div class="title-option">
                              <label><?php echo esc_html__('Text Transform', 'locksmith') ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                            <select name="locksmith_navigation-transform"
                                id="locksmith_navigation-transform" class="text_transform">
                          <option
                            value="none" <?php if (locksmith_get_option('locksmith_navigation-transform', 'none') == 'none') {
                            echo 'selected';
                          } ?>>Normal
                          </option>
                          <option
                            value="uppercase" <?php if (locksmith_get_option('locksmith_navigation-transform', 'none') == 'uppercase') {
                            echo 'selected';
                          } ?>>UPPERCASE
                          </option>
                          <option
                            value="lowercase" <?php if (locksmith_get_option('locksmith_navigation-transform', 'none') == 'lowercase') {
                            echo 'selected';
                          } ?>>lowercase
                          </option>
                        </select>
                            </div>
                          </li>
                          <li>
                            <div class="title-option">
                              <label><?php echo esc_html__('Font size', 'locksmith') ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                            <?php $locksmith_body_font_size = locksmith_get_option('locksmith_navigation-font-size', '14');
                        ?>
                        <select name="locksmith_navigation-font-size"
                                id="locksmith_navigation-font-size" class="text_size">
                          <option
                            value="default"><?php echo esc_html__('Default', 'locksmith') ?></option>
                          <?php foreach ($fontsizeArray as $font_size_item) {
                            $font_size = $font_size_item;
                            ?>
                            <option
                              value="<?php echo esc_attr($font_size_item) ?>" <?php if (locksmith_get_option('locksmith_navigation-font-size', '14') == $font_size)
                              echo "selected='selected'" ?> ><?php echo esc_attr($font_size_item) ?></option>
                          <?php } ?>
                        </select>
                            </div>
                          </li>
                          <li>
                            <div class="title-option">
                              <label><?php echo esc_html__('Font subsets', 'locksmith') ?></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                            <select id="locksmith_navigation-text-font-subsets"
                                name="locksmith_navigation-text-font-subsets"
                                class="font_subsets">
                          <option
                            value="latin"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'latin') {
                            echo "selected";
                          } ?>>Latin
                          </option>
                          <option
                            value="cyrillic-ext"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'cyrillic-ext') {
                            echo "selected";
                          } ?>>Cyrillic Extended
                          </option>
                          <option
                            value="greek-ext"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'greek-ext') {
                            echo "selected";
                          } ?>>Greek Extended
                          </option>
                          <option
                            value="greek"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'greek') {
                            echo "selected";
                          } ?>>Greek
                          </option>
                          <option
                            value="vietnamese"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'vietnamese') {
                            echo "selected";
                          } ?>>Vietnamese
                          </option>
                          <option
                            value="latin-ext"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'latin-ext') {
                            echo "selected";
                          } ?>>Latin Extended
                          </option>
                          <option
                            value="cyrillic"<?php if (locksmith_get_option('locksmith_navigation-text-font-subsets', 'latin') == 'cyrillic') {
                            echo "selected";
                          } ?>>Cyrillic
                          </option>
                        </select>
                            </div>
                          </li>
                          <li>
                            <div class="title-option">
                              <label></label>
                              <p></p>
                            </div>
                            <div class="value-option">
                            </div>
                          </li>
                        </ul>
                      </div>

                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!---------------------------------- Fonts Settings ------------------------>
          <!-- Tab Cistom css & js --->
          <div id="customcssandjs" class="ui-tabs-panel ui-corner-bottom ui-widget-content" aria-labelledby="ui-id-1" role="tabpanel" aria-hidden="false">
            <table class="form-table">
              <tbody>
                <tr>
                  <td>
                    <!-- Tabs title ------>
                    <div class="groups_tabs">
                      <ul class="g_tab">
                        <li data-tab="GeneralSettings_tab" class="current">
                          <h3>General Settings</h3>
                        </li>
                      </ul>
                    </div>
                    <!-- Tabs content ------>
                    <!-- General Settings --->
                    <div id="GeneralSettings_tab" class="tab-content current">
                      <ul class="assets_options">

                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Custom css', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <textarea rows="10" cols="70" name="locksmith_theme_custom_css"
                                              placeholder="<?php echo esc_attr__('Put your style here', 'locksmith') ?>"><?php echo esc_html(locksmith_get_option('locksmith_theme_custom_css', '')); ?></textarea>
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Custom JavaScript', 'locksmith'); ?></label>
                            <p></p>
                          </div>
                          <div class="value-option">
                          <textarea rows="10" cols="70" name="locksmith_theme_custom_js"
                                              placeholder="<?php echo esc_attr__('Put your JavaScript here', 'locksmith') ?>"><?php echo esc_js(locksmith_get_option('locksmith_theme_custom_js', '')); ?></textarea>
                          </div>
                        </li>
                      </ul>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

        <!-- Tab footerSettings --->
        <div id="FooterSettings" class="ui-tabs-panel ui-corner-bottom ui-widget-content" aria-labelledby="ui-id-1" role="tabpanel" aria-hidden="false">
            <table class="form-table">
              <tbody>
                <tr>
                  <td>
                    <!-- Tabs title ------>
                    <div class="groups_tabs">
                      <ul class="g_tab">
                        <li data-tab="GeneralSettings_tab" class="current">
                          <h3>General Settings</h3>
                        </li>
                      </ul>
                    </div>
                    <!-- Tabs content ------>
                    <!-- General Settings --->
                    <div id="GeneralSettings_tab" class="tab-content current">
                      <ul class="assets_options">

                        <li class="locksmith_footer_columns">
                          <div class="title-option">
                            <label><?php echo esc_html__('Footer columns', 'locksmith'); ?></label>
                          </div>
                          <div class="value-option">
                          <?php $locksmith_footer_columns = locksmith_get_option('locksmith_footer_columns', 'three_columns'); ?>
                                <input type="radio" id="locksmith_footer1" name="locksmith_footer_columns"
                                      value="one_columns"
                                      checked="<?php if ($locksmith_footer_columns == 'one_columns') {
                                        echo 'checked';
                                      } ?>"/>
                                <label for="locksmith_footer1"
                                      class="locksmith_footer1 <?php if ($locksmith_footer_columns == 'one_columns') {
                                        echo 'label_selected ';
                                      } ?>"></label>

                                <input type="radio" id="locksmith_footer2" name="locksmith_footer_columns"
                                      value="tow_a_columns"
                                      checked="<?php if ($locksmith_footer_columns == 'tow_a_columns') {
                                        echo 'checked';
                                      } ?>"/>
                                <label for="locksmith_footer2"
                                      class="locksmith_footer2 <?php if ($locksmith_footer_columns == 'tow_a_columns') {
                                        echo 'label_selected ';
                                      } ?>"></label>

                                <input type="radio" id="locksmith_footer3" name="locksmith_footer_columns"
                                      value="tow_b_columns"
                                      checked="<?php if ($locksmith_footer_columns == 'tow_b_columns') {
                                        echo 'checked';
                                      } ?>"/>
                                <label for="locksmith_footer3"
                                      class="locksmith_footer3 <?php if ($locksmith_footer_columns == 'tow_b_columns') {
                                        echo 'label_selected ';
                                      } ?>"></label>

                                <input type="radio" id="locksmith_footer4" name="locksmith_footer_columns"
                                      value="tow_c_columns"
                                      checked="<?php if ($locksmith_footer_columns == 'tow_c_columns') {
                                        echo 'checked';
                                      } ?>"/>
                                <label for="locksmith_footer4"
                                      class="locksmith_footer4 <?php if ($locksmith_footer_columns == 'tow_c_columns') {
                                        echo 'label_selected ';
                                      } ?>"></label>

                                <input type="radio" id="locksmith_footer5" name="locksmith_footer_columns"
                                      value="three_columns"
                                      checked="<?php if ($locksmith_footer_columns == 'three_columns') {
                                        echo 'checked';
                                      } ?>"/>
                                <label for="locksmith_footer5"
                                      class="locksmith_footer5 <?php if ($locksmith_footer_columns == 'three_columns') {
                                        echo 'label_selected';
                                      } ?>"></label>
                          </div>
                        </li>
                        <li class="imgset">
                          <div class="title-option">
                            <label><?php echo esc_html__('Footer Background', 'locksmith'); ?></label>
                          </div>
                          <div class="value-option">
                              <?php
                                 $locksmith_footer_path = locksmith_get_option('locksmith_footer_bg_path', '');
                                 if (!empty($locksmith_footer_path)): ?>
                                  <img src="<?php print esc_url($locksmith_footer_path); ?>"
                                       style="max-height: 70px;"/> <?php endif;
                                ?>
                              <input type="hidden" name="locksmith_footer_bg_path" id="locksmith_footer_bg_path" value="<?php print esc_attr($locksmith_footer_path) ?>"/>
                              <input class="button add_image" name="_locksmith_upload_bg_btn" id="locksmith_upload_bg_btn" value="<?php echo esc_attr__('Upload', 'locksmith') ?>"/>
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label><?php echo esc_html__('Footer Copyright text', 'locksmith'); ?></label>
                          </div>
                          <div class="value-option">
                          <?php
                              $locksmith_copyright = locksmith_get_option('locksmith_copyright', '');
                              $locksmith_copyright = (!empty($locksmith_copyright)) ? locksmith_get_option('locksmith_copyright', '') : ''; ?>
                              <input type="text" class="locksmith_txt_big" name="locksmith_copyright"
                                    placeholder="<?php echo esc_attr__('Footer Copyright text', 'locksmith') ?>"
                                    value="<?php echo esc_attr($locksmith_copyright); ?>">
                          </div>
                        </li>
                        <li>
                          <div class="title-option">
                            <label></label>
                          </div>
                          <div class="value-option">
                        
                          </div>
                        </li>
                      </ul>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
        </div>

        <!-- Tab Importer --->
        <div id="importer" class="ui-tabs-panel ui-corner-bottom ui-widget-content" aria-labelledby="ui-id-1" role="tabpanel" aria-hidden="false">
            <table class="form-table">
              <tbody>
                <tr>
                  <td>
                <div class="import-demo-screenshot">
                  <?php
                             //     if (!function_exists ('locksmith_import_demo')) {
                      
                  ?>
                </div>
                  </td>
                </tr>
              </tbody>
            </table>
        </div>
         

        </div>
        <div class="height columns wp-core-ui wd-validate">
          <button type="button" name="reset" class="button panel-reset"> Reset Options </button>
          <button type="submit" name="search" value="Update Options" class="button success button-primary">Update Options</button>
        </div>
        <div class="height columns wp-core-ui wd-validate down">
          <button type="button" name="reset" class="button panel-reset">Reset Options</button>
          <button type="submit" name="search" value="Update Options" class="button success button-primary">Update Options</button>
        </div>
   
    </form>
    </div>


   
    <?php
  }
}




