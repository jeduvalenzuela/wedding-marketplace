jQuery(document).ready(function ($) {
    $(document).on('click', '.wm-like-button', function (e) {
        e.preventDefault();
        var $btn = $(this);
        var proveedorId = $btn.data('proveedor-id');

        $.ajax({
            url: wm_ajax.ajax_url,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'wm_toggle_like',
                proveedor_id: proveedorId,
                nonce: wm_ajax.nonce
            },
            success: function (response) {
                if (response && response.success) {
                    $btn.toggleClass('liked');
                    $btn.find('.count').text(response.data.count);
                } else if (response && response.data && response.data.message) {
                    alert(response.data.message);
                } else {
                    alert(wm_ajax.i18n.login_required);
                }
            },
            error: function () {
                alert(wm_ajax.i18n.login_required);
            }
        });
    });
});
