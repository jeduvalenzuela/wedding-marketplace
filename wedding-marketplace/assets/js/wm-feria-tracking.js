(function () {
    if (typeof wm_feria_tracking === 'undefined' || !wm_feria_tracking.ajax_url || !wm_feria_tracking.nonce) {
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

    function postTrack(action, payload) {
        var data = new FormData();
        data.append('action', action);
        data.append('nonce', wm_feria_tracking.nonce);

        Object.keys(payload).forEach(function (key) {
            data.append(key, payload[key]);
        });

        fetch(wm_feria_tracking.ajax_url, {
            method: 'POST',
            credentials: 'same-origin',
            body: data
        }).catch(function () {
            // noop
        });
    }

    function normalizeUrl(url) {
        if (!url) {
            return '';
        }

        try {
            var parsed = new URL(url, window.location.origin);
            return parsed.href.replace(/\/$/, '');
        } catch (e) {
            return '';
        }
    }

    if (wm_feria_tracking.view_post_id && wm_feria_tracking.view_cookie && !getCookie(wm_feria_tracking.view_cookie)) {
        postTrack('wm_track_feria_view', {
            post_id: wm_feria_tracking.view_post_id
        });
    }

    var clickItems = document.querySelectorAll('[data-wm-feria-click]');
    if (clickItems.length) {
        clickItems.forEach(function (item) {
            item.addEventListener('click', function () {
                var postId = item.getAttribute('data-post-id');
                var clickType = item.getAttribute('data-click-type') || 'post';

                if (!postId) {
                    return;
                }

                postTrack('wm_track_feria_click', {
                    post_id: postId,
                    click_type: clickType
                });
            });
        });
    }

    document.addEventListener('click', function (event) {
        var link = event.target.closest('a[href]');
        if (!link) {
            return;
        }

        if (link.hasAttribute('data-wm-feria-click')) {
            return;
        }

        var href = link.getAttribute('href');
        var normalizedHref = normalizeUrl(href);
        if (!normalizedHref) {
            return;
        }

        var registerUrl = normalizeUrl(wm_feria_tracking.feria_register_url || '');
        var feriaPermalink = normalizeUrl(wm_feria_tracking.feria_permalink || '');

        if (registerUrl && normalizedHref === registerUrl && wm_feria_tracking.view_post_id) {
            postTrack('wm_track_feria_click', {
                post_id: wm_feria_tracking.view_post_id,
                click_type: 'registro'
            });
            return;
        }

        if (feriaPermalink && normalizedHref === feriaPermalink && wm_feria_tracking.view_post_id) {
            postTrack('wm_track_feria_click', {
                post_id: wm_feria_tracking.view_post_id,
                click_type: 'post'
            });
            return;
        }

        postTrack('wm_track_feria_click', {
            target_url: normalizedHref,
            click_type: 'post'
        });
    });
})();
