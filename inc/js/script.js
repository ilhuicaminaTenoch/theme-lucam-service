jQuery(document).ready(function ($) {

  "use strict";

  var locksmith_font_family = "";
  var locksmith_font_weight = "";
  var locksmith_font_subsets = "";


  $("#tabs-2 select.font_familly").on('change', function () {
    locksmith_font_family = $(this).find(":selected").val();

    $("#wd-google-fonts-css").attr("href", "http://fonts.googleapis.com/css?family=" + locksmith_font_family + ":" + locksmith_font_weight + "&subset=" + locksmith_font_subsets);
    $(this).closest("tbody").find("p").css("font-family", locksmith_font_family);
    $(this).closest("tbody").find("h2").css("font-family", locksmith_font_family);
    $(this).closest("tbody").find("ul li").css("font-family", locksmith_font_family);
  });

  $("#tabs-2 select.font_weight").on('change', function () {
    locksmith_font_family = $(this).find(":selected").val();

    $(this).closest("tbody").find("p").css("font-weight", locksmith_font_family);
    $(this).closest("tbody").find("h2").css("font-weight", locksmith_font_family);
    $(this).closest("tbody").find("ul li").css("font-weight", locksmith_font_family);
  });


  $("#tabs-2 select.text_transform").on('change', function () {
    locksmith_font_family = $(this).find(":selected").val();

    $(this).closest("tbody").find("p").css("text-transform", locksmith_font_family);
    $(this).closest("tbody").find("h2").css("text-transform", locksmith_font_family);
    $(this).closest("tbody").find("ul li").css("text-transform", locksmith_font_family);
  });

  $("#tabs-2 select.text_size").on('change', function () {
    locksmith_font_family = $(this).find(":selected").val();
    $(this).closest("tbody").find("p").css("font-size", locksmith_font_family + 'px');
    $(this).closest("tbody").find("h2").css("font-size", locksmith_font_family + 'px');
    $(this).closest("tbody").find("ul li").css("font-size", locksmith_font_family + 'px');
  });

  $("#tabs-2 select.font_subsets").on('change', function () {
    locksmith_font_family = $(this).find(":selected").val();
    $("#wd-google-fonts-css").attr("href", "http://fonts.googleapis.com/css?family=" + locksmith_font_family + ":" + locksmith_font_weight + "&subset=" + locksmith_font_subsets);
  });


  $('#locksmith_show_adress_bar').on('change', function () {
    console.log($(this).attr("checked"));
    if ($(this).attr("checked")) {
      $('.address_bar_item').removeClass('hidden_item');
    } else {
      $('.address_bar_item').addClass('hidden_item');
    }
  });

  $('.locksmith_footer_columns label').on('click', function () {
    if (!$(this).hasClass('label_selected')) {
      $('.locksmith_footer_columns .label_selected').removeClass('label_selected');
      $(this).addClass('label_selected');
    }
  })




  /*--------------------------------------*/
  var curent_sreen = '';

  function locksmith_add_ckeckbox_class() {
    curent_sreen = $("input:radio[name='locksmith_start_screan']:checked").val();
    $("input[name='locksmith_start_screan']").parent().removeClass('selected');

    $("input[value='" + curent_sreen + "'][name='locksmith_start_screan']").parent().addClass('selected');
  }


  $("#tabs").tabs(); //initialize tabs
  $(function () {
    $("#tabs").tabs({
      activate: function (event, ui) {
        var scrollTop = $(window).scrollTop(); // save current scroll position
        window.location.hash = ui.newPanel.attr('id'); // add hash to url
        $(window).scrollTop(scrollTop); // keep scroll at current position
      }
    });
  });
  $('.wd-color-picker').wpColorPicker(
    {format: 'rgba'}
  );
  $('ul.g_tab li').on('click',function(){
    var tab_id = $(this).attr('data-tab');
    var fromParent = $(this).closest('.groups_tabs');
    console.log(fromParent);
    $('ul.g_tab li', fromParent).removeClass('current');
    $('.tab-content', fromParent).removeClass('current');
    $(this).addClass('current');
    $("#"+tab_id, fromParent).addClass('current');
  });
  // reload the form when the checkbox is changed
  locksmith_add_ckeckbox_class();
  $('.locksmith_start_screan').on('click', function (e) {
    if (curent_sreen != $(this).val()) {
      locksmith_add_ckeckbox_class();
      $(this).closest('form').submit();
    }
  });

  if (typeof wp.media !== 'undefined') {

    var _custom_media = true, _orig_send_attachment = wp.media.editor.send.attachment;

    $('.uploader .button').on('click', function (e) {
      var send_attachment_bkp = wp.media.editor.send.attachment;
      var button = $(this);
      var id = button.attr('id').replace('_button', '');
      _custom_media = true;
      wp.media.editor.send.attachment = function (props, attachment) {
        if (_custom_media) {
          $("#" + id).val(attachment.url);
        } else {
          return _orig_send_attachment.apply(this, [props, attachment]);
        }
        ;
      };

      wp.media.editor.open(button);
      return false;
    });

    $('.add_media').on('click', function () {
      _custom_media = false;
    });

  }

  $('.logo_position').on('change', 'input[name=locksmith_logo_position]:radio', function (e) {
    var input_value = $(this).attr('id');
    $('.logo_position label').removeClass("label_selected");
    $("." + input_value).addClass("label_selected");
  });
  $('.import-demo-screenshot').on('change', 'input[name=locksmith_footer_columns]:radio', function (e) {
    var input_value = $(this).attr('id');
    $('.locksmith_footer_columns label').removeClass("label_selected");
    $("." + input_value).addClass("label_selected");
  });

  $('.import-demo-screenshot').on('change', 'input[name=demo_screenshot]:radio', function (e) {
    var input_value = $(this).attr('id');
    $('.import-demo-screenshot label').removeClass("label_selected");
    $("." + input_value).addClass("label_selected");
  });
//---------page setting-----------
  $(function () {
    $('#locksmith_page_title_area_style').on('change', function () {
      var selected = $(this).find(':selected').text();
      //alert(selected);
      if (selected == 'Standard Style') {
        $(".locksmith_show_hide.float_left").hide();
      } else {
        $(".locksmith_show_hide.float_left").show();
      }
      //$('#' + selected).show();
    }).on('change')
  });

});

