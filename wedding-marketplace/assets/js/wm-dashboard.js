(function () {
    if (!window.wm_dashboard) {
        return;
    }

    var ajaxUrl = window.wm_dashboard.ajax_url;
    var nonce = window.wm_dashboard.nonce;

    function postAjax(action, data, onDone) {
        var payload = new FormData();
        payload.append('action', action);
        payload.append('nonce', nonce);
        Object.keys(data).forEach(function (key) {
            payload.append(key, data[key]);
        });

        fetch(ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            body: payload
        })
            .then(function (response) { return response.json(); })
            .then(function (json) {
                onDone(json);
            })
            .catch(function () {
                onDone({ success: false });
            });
    }

    function handleCloseForms() {
        var forms = document.querySelectorAll('.js-wm-lead-close');
        if (!forms.length) {
            return;
        }

        forms.forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                var leadId = form.querySelector('input[name="lead_id"]');
                var status = form.querySelector('input[name="status"]');
                if (!leadId || !status) {
                    return;
                }

                postAjax('wm_update_lead_status_ajax', {
                    lead_id: leadId.value,
                    status: status.value
                }, function (json) {
                    if (json && json.success) {
                        form.closest('.wm-lead-row').classList.add('is-closed');
                    }
                });
            });
        });
    }

    function handleReplyForms() {
        var forms = document.querySelectorAll('.js-wm-lead-reply');
        if (!forms.length) {
            return;
        }

        forms.forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();
                var leadId = form.querySelector('input[name="lead_id"]');
                var message = form.querySelector('textarea[name="reply_message"]');
                if (!leadId || !message) {
                    return;
                }

                postAjax('wm_reply_lead_ajax', {
                    lead_id: leadId.value,
                    reply_message: message.value
                }, function (json) {
                    if (json && json.success) {
                        message.value = '';
                    }
                });
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        handleCloseForms();
        handleReplyForms();
    });
})();
