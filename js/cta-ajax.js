jQuery(document).ready(function ($) {

    var container = $('#mrk-dynamic-cta');

    if (!container.length) {
        return;
    }

    var postType = container.data('posttype');

    $.ajax({
        url:   cta_ajax.ajax_url,
        type:  'POST',
        cache: false,
        data: {
            action:    'load_dynamic_cta',
            post_type: postType,
            rand:      Math.random() // extra cache-buster
        },
        success: function (response) {
            container.html(response);

            // Apply button hover colour from data attribute set by PHP
            var $btn = container.find('.mrk-cta-btn');
            var hoverColor = container.find('.mrk-dynamic-cta').data('btn-hover');

            if ($btn.length && hoverColor) {
                var defaultColor = $btn.css('background-color');

                $btn.on('mouseenter', function () {
                    $(this).css('background-color', hoverColor);
                }).on('mouseleave', function () {
                    $(this).css('background-color', defaultColor);
                });
            }
        },
        error: function (xhr, status, error) {
            console.error('Dynamic CTA AJAX error:', status, error);
            container.html('');
        }
    });

});
