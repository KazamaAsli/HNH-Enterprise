(function () {
    'use strict';

    function setLoading(form) {
        if (form.dataset.submitting === 'true') {
            return false;
        }
        form.dataset.submitting = 'true';
        form.setAttribute('aria-busy', 'true');

        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach(function (button) {
            button.dataset.originalHtml = button.innerHTML;
            button.classList.add('disabled');
            button.setAttribute('aria-disabled', 'true');
            button.style.pointerEvents = 'none';

            var spinner = document.createElement('span');
            spinner.className = 'spinner-border spinner-border-sm me-2';
            spinner.setAttribute('role', 'status');
            spinner.setAttribute('aria-hidden', 'true');
            var label = button.getAttribute('data-loading-text') || 'Processing...';
            button.replaceChildren(spinner, document.createTextNode(label));
        });
        return true;
    }

    function resetLoading(form) {
        form.dataset.submitting = 'false';
        form.removeAttribute('aria-busy');
        form.querySelectorAll('[data-original-html]').forEach(function (button) {
            button.innerHTML = button.dataset.originalHtml;
            delete button.dataset.originalHtml;
            button.classList.remove('disabled');
            button.removeAttribute('aria-disabled');
            button.style.pointerEvents = '';
        });
    }

    document.addEventListener('submit', function (event) {
        var form = event.target.closest('[data-sales-document-form]');
        if (!form) return;
        if (!setLoading(form)) event.preventDefault();
    });

    window.addEventListener('pageshow', function () {
        document.querySelectorAll('[data-sales-document-form]').forEach(resetLoading);
    });
})();
