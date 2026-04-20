jQuery(function ($) {

    var defaults = {
        bg_color:      '#2A261F',
        text_color:    '#ffffff',
        btn_color:     '#D01C00',
        btn_hover:     '#0e926b',
        btn_txt_color: '#ffffff',
        padding:       '20',
        border_radius: '0',
        font_size:     '16',
    };

    /* ── Colour pickers ── */
    $('.dcta-color-picker').each(function () {
        var $input  = $(this);
        var target  = $input.data('target');

        $input.wpColorPicker({
            change: function (event, ui) {
                var color = ui.color.toString();
                updatePreview(target, color);
            },
            clear: function () {
                updatePreview(target, '');
            }
        });
    });

    /* ── Range sliders sync with number inputs ── */
    $('.dcta-range-slider').on('input change', function () {
        var val     = $(this).val();
        var linked  = $(this).data('linked');
        // update the linked number input (same data-target)
        $('[data-target="' + linked + '"]').val(val);
        updatePreview(linked, val);
    });

    $('.dcta-range-input').on('input change', function () {
        var val    = $(this).val();
        var target = $(this).data('target');
        // update paired slider
        $('.dcta-range-slider[data-linked="' + target + '"]').val(val);
        updatePreview(target, val);
    });

    /* ── Live preview update ── */
    function updatePreview(target, value) {
        var $preview    = $('#dcta-preview');
        var $previewBtn = $('#dcta-preview-btn');

        switch (target) {
            case 'preview-bg':
                $preview.css('background-color', value);
                break;
            case 'preview-text':
                $preview.find('h3, p').css('color', value);
                break;
            case 'preview-btn':
                $previewBtn.css('background-color', value);
                // store for hover
                $previewBtn.data('bg', value);
                break;
            case 'preview-btn-hover':
                $previewBtn.data('hover', value);
                break;
            case 'preview-btn-txt':
                $previewBtn.css('color', value);
                break;
            case 'preview-padding':
                $preview.css('padding', value + 'px');
                break;
            case 'preview-radius':
                $preview.css('border-radius', value + 'px');
                break;
            case 'preview-font':
                $preview.css('font-size', value + 'px');
                break;
        }
    }

    /* ── Button hover effect in preview ── */
    $('#dcta-preview-btn').on('mouseenter', function () {
        var hoverColor = $(this).data('hover') ||
            $('[data-target="preview-btn-hover"]').val();
        if (hoverColor) $(this).css('background-color', hoverColor);
    }).on('mouseleave', function () {
        var bgColor = $(this).data('bg') ||
            $('[data-target="preview-btn"]').val();
        if (bgColor) $(this).css('background-color', bgColor);
    });

    /* ── Reset to defaults ── */
    $('#dcta-reset-defaults').on('click', function () {
        if (!confirm('Reset all styles to their default values?')) return;

        // Colour pickers
        $.each(['bg_color', 'text_color', 'btn_color', 'btn_hover', 'btn_txt_color'], function (i, key) {
            var targetMap = {
                bg_color:      'preview-bg',
                text_color:    'preview-text',
                btn_color:     'preview-btn',
                btn_hover:     'preview-btn-hover',
                btn_txt_color: 'preview-btn-txt',
            };
            var $input = $('input[name="dcta_styles[' + key + ']"]');
            $input.val(defaults[key]).trigger('change');
            // Also update the wpColorPicker swatch
            try { $input.wpColorPicker('color', defaults[key]); } catch(e){}
            updatePreview(targetMap[key], defaults[key]);
        });

        // Range / number fields
        $.each({ padding: 'preview-padding', border_radius: 'preview-radius', font_size: 'preview-font' }, function (key, previewTarget) {
            var val = defaults[key];
            $('input[name="dcta_styles[' + key + ']"]').val(val);
            $('.dcta-range-slider[data-linked="' + previewTarget + '"]').val(val);
            updatePreview(previewTarget, val);
        });
    });

});
