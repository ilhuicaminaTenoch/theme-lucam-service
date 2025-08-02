jQuery(document).ready(function ($) {
    "use strict";
    $('.wd-color-picker').colorpicker(
        {format: 'rgba'}
    );

    //---------------logo script-----------
    jQuery('#locksmith_upload_btn').on('click',function () {
        wp.media.editor.send.attachment = function (props, attachment) {
            jQuery('#locksmith_logo_path').val(attachment.url);
        }
        wp.media.editor.open(this);

        return false;
    });

    //---------------footer bg script-----------
    jQuery('#locksmith_upload_bg_btn').on('click',function () {
        wp.media.editor.send.attachment = function (props, attachment) {
            jQuery('#locksmith_footer_bg_path').val(attachment.url);
        }
        wp.media.editor.open(this);

        return false;
    });

    //------single background post script-----
    jQuery('#locksmith_upload_single_post').on('click',function () {
        wp.media.editor.send.attachment = function (props, attachment) {
            jQuery('#locksmith_bg_single_post_path').val(attachment.url);
        }
        wp.media.editor.open(this);
        return false;
    });
    //-------------------------------------

});