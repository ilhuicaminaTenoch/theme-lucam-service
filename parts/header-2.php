<header class='l-header creative-layout'>
  <div class="top-bar-container contain-to-grid sticky <?php if (locksmith_get_option('locksmith_menu_layout') == 2) {
    echo 'header_layout_tow';
  } ?> ">
    <nav class="top-bar" data-topbar="">
      <ul class="title-area">
        <li class="name">
          <?php
          $locksmith_logo_path = locksmith_get_option('locksmith_logo_path', '') ?>
          <h1>
            <a title="<?php echo bloginfo("name"); ?>" rel="home" href="<?php echo esc_url(home_url('/')); ?>">
              <?php if ($locksmith_logo_path != '') { ?>
                <img alt="<?php echo esc_html__("logo","locksmith") ?>" src="<?php echo esc_attr($locksmith_logo_path) ?>">
              <?php } else {
                bloginfo('title');
              } ?>
            </a>
          </h1>
        </li>
        <li class="toggle-topbar menu-icon">
          <a href="#"><span><?php echo esc_html__('Menu', 'locksmith') ?></span></a>
        </li>
      </ul>
      <section class="creative top-bar-section right">
        <div class="show-for-large-up creative-social">
          <?php
          if (locksmith_get_option('locksmith_show_adress_bar') == '1') {
            locksmith_social_media();
           } ?>
        </div>
        <?php wp_nav_menu(array('theme_location' => 'primary', 'walker' => new locksmith_top_bar_walker, 'fallback_cb' => 'locksmith_main_menu_fallback')) ?>
      </section>
    </nav>

  </div>

</header>