<?php

if (!function_exists('locksmith_dsm')) {

  function locksmith_dsm($var) {

    print "<pre>" . print_r($var, true) . "</pre>";

  }

}


function locksmith_is_blog() {

  global $post;

  $posttype = get_post_type($post);

  return (((is_archive()) || (is_author()) || (is_category()) || (is_home()) || (is_single()) || (is_tag())) && ($posttype == 'post')) ? true : false;

}

// retrieves the attachment ID from the file URL
function wd_get_image_id($locksmith_image_url) {
  global $wpdb;
  $locksmith_image_url = esc_sql($locksmith_image_url);
  $locksmith_attachment = $wpdb->get_col($wpdb->prepare("SELECT ID FROM $wpdb->posts WHERE guid='%s';", $locksmith_image_url));
  if (isset($locksmith_attachment[0])) {
    return $locksmith_attachment[0];
  }
}

function locksmith_get_categories($taxonomy = '') {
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


if (!function_exists('locksmith_social_media')){
  function locksmith_social_media(){
    ?>
    <ul class="social-icons inline-list">
      <?php if (locksmith_get_option('locksmith_phone', '') != '' && !is_404()) {
        ?>
        <li class="call"><?php echo esc_html__('Call us:', 'locksmith') ?>
          <span><?php echo html_entity_decode(locksmith_get_option('locksmith_phone', '')) ?></span></li>
        <?php
      } ?>

      <?php if (locksmith_get_option('locksmith_facebook') != ""): ?>
        <li class="facebook">
          <a href="<?php echo esc_url(locksmith_get_option('locksmith_facebook', '')) ?>"><i class="fa fa-facebook"></i></a>
        </li>
      <?php endif;
      if (locksmith_get_option('locksmith_twitter') != ""): ?>
        <li class="twitter">
          <a href="<?php echo esc_url(locksmith_get_option('locksmith_twitter', '')) ?>"><i
              class="fa fa-twitter"></i></a>
        </li>
      <?php endif;
      if (locksmith_get_option('locksmith_google_plus') != ""): ?>
        <li class="googleplus">
          <a href="<?php echo esc_url(locksmith_get_option('locksmith_google_plus', '')) ?>"><i
              class="fa fa-linkedin"></i></a>
        </li>
      <?php endif; ?>
    </ul>
    <?php
  }
}
function locksmith_import_demo () {
  
    ?>
    <div id="tabs-6">
        <div id="wd-metaboxes-general" class="wrap wd-page wd-page-info" style="padding: 20px;background-color: #FFF;">
            <table class="form-table">
                <tbody>
                <tr>
                    <td style="display: none;"></td>
                    <td class="import-demo-screenshot" style="padding-left: 250px;">
                        <em class="wd-field-description"><?php echo esc_html__ ('Select demo to import', 'locksmith'); ?> : </em>
                        <select name="Demo_selector" id="Demo_selector" class="form-control wd-form-element">
                            <option value="demo-1">Demo 1</option>
                            <option value="demo-2">Demo 2</option>
                        </select><br>
                        <label class="demo-1 demos_label" for="demo-1"></label>
                        <label class="demo-2 demos_label" for="demo-2" style="display: none"></label>
                        <label class="demo-3 demos_label" for="demo-3" style="display: none"></label>
                    </td>
                </tr>
                <tr>
                    <td style="display:none;"></td>
                    <td style="padding-left: 250px;">
                        <em class="wd-field-description"><?php echo esc_html__ ('Import Type', 'locksmith'); ?> : </em>
                        <select name="import_option" id="import_option" class="form-control wd-form-element">
                            <option value=""><?php echo esc_html__ ('Please Select', 'locksmith'); ?></option>
                            <option value="complete_content"><?php echo esc_html__ ('All', 'locksmith'); ?></option>
                            <option value="content"><?php echo esc_html__ ('Content', 'locksmith'); ?></option>
                            <option value="widgets"><?php echo esc_html__ ('Widgets', 'locksmith'); ?></option>
                            <option value="options"><?php echo esc_html__ ('Options', 'locksmith'); ?></option>
                            <option value="menus"><?php echo esc_html__ ('Menus', 'locksmith'); ?></option>
                        </select>
                    </td>
                </tr>
                <tr id="tr_import_attachments" style="display:none;">
                    <td style="display: none;"></td>
                    <td style="padding-left: 250px;">
                        <p><?php echo esc_html__ ('Do you want to import media files?', 'locksmith'); ?></p>
                        <input type="checkbox" value="1" class="wd-form-element" name="import_attachments" id="import_attachments"/>
                    </td>
                </tr>
                <tr id="tr_delete_menus" style="display:none;">
                    <td style="display: none;"></td>
                    <td style="padding-left: 250px;">
                        <p><?php echo esc_html__ ('Do you want to delete all existing menus?', 'locksmith'); ?></p>
                        <input type="checkbox" value="1" class="wd-form-element" name="delete_menus" id="delete_menus"/>
                    </td>
                </tr>
                <tr>
                    <td style="display: none;"></td>
                    <td style="padding-left: 250px;">
                        <input type="submit" class="button button-primary" value="<?php echo esc_html__ ('Import', 'locksmith'); ?>" name="import" id="import_demo_data"/>
                        <img id="loading_gif" src="<?php echo get_template_directory_uri () . '/images/loading_import.gif'; ?>" style="margin-left:20px; display:none"/>
                        <img id="OK_result" src="<?php echo get_template_directory_uri () . '/images/OK_result.png'; ?>" style="margin-left:20px; display:none"/>
                        <img id="NOK_result" src="<?php echo get_template_directory_uri () . '/images/NOK_result.png'; ?>" style="margin-left:20px; display:none"/>
                    </td>
                </tr>
                <tr>
                    <td style="display: none;"></td>
                    <td style="padding-left: 250px;">
                        <span><?php esc_html_e ('The import process may take some time. Please be patient.', 'locksmith') ?> </span><br/>
                        <div class="import_load">
                            <div class="wd-progress-bar-wrapper html5-progress-bar">
                                <div class="progress-bar-wrapper">
                                    <progress id="progressbar" value="0" max="100"></progress>
                                </div>
                                <div class="progress-value">0%</div>
                                <div class="progress-bar-message"></div>
                                <div class="error-message" style="color:#990000; font-weight:bold;"></div>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style="display: none;"></td>
                    <td style="text-align: center;">
                        <div class="alert alert-warning">
                            <strong><?php echo esc_html__ ('Important notes:', 'locksmith') ?></strong>
                            <ul>
                                <li><?php echo esc_html__ ('Please note that import process will take time needed to download all attachments from demo web site.', 'locksmith'); ?></li>
                                <li> <?php echo esc_html__ ('If you plan to use shop, please install <b>WooCommerce</b> before you run import.', 'locksmith') ?></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>
        </div>

    </div>
    <?php
}
