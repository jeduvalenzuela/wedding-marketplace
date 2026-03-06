(function () {
    if (typeof wm_views === 'undefined' || !wm_views.post_id) {
        return;
    }

    function getCookie(name) {
        var value = '; ' + document.cookie;
        var parts = value.split('; ' + name + '=');
        if (parts.length === 2) {
            return parts.pop().split(';').shift();
        }
        return '';
    }

    if (getCookie(wm_views.cookie)) {
        return;
    }

    var data = new FormData();
    data.append('action', 'wm_track_view');
    data.append('nonce', wm_views.nonce);
    data.append('post_id', wm_views.post_id);

    fetch(wm_views.ajax_url, {
        method: 'POST',
        credentials: 'same-origin',
        body: data
    }).catch(function () {
        // noop
    });
})();
