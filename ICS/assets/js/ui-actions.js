(function () {
    'use strict';

    /*
     * Shared UI actions (Lyra):
     * - data-confirm: shadcn-style alert dialog when #confirm-dialog exists,
     *   native confirm as fallback (pages without the dialog markup).
     * - [data-copy-href]: copy an absolute URL to the clipboard.
     * - .print-action: window.print()
     */
    var dialog = document.getElementById('confirm-dialog');
    var confirmMessage = document.getElementById('confirm-message');
    var confirmAccept = document.getElementById('confirm-accept');
    var confirmCancel = document.getElementById('confirm-cancel');
    var pendingAction = null;
    var previouslyFocused = null;

    function closeDialog(confirmed) {
        if (!dialog) {
            return;
        }
        dialog.hidden = true;
        var action = pendingAction;
        pendingAction = null;
        if (confirmed && action) {
            action();
        }
        if (previouslyFocused && typeof previouslyFocused.focus === 'function') {
            previouslyFocused.focus();
        }
        previouslyFocused = null;
    }

    function askConfirm(message, onConfirm) {
        if (!dialog || !confirmMessage || !confirmAccept || !confirmCancel) {
            if (window.confirm(message)) {
                onConfirm();
            }
            return;
        }
        confirmMessage.textContent = message;
        pendingAction = onConfirm;
        previouslyFocused = document.activeElement;
        dialog.hidden = false;
        confirmCancel.focus();
    }

    if (dialog && confirmAccept && confirmCancel) {
        confirmAccept.addEventListener('click', function () {
            closeDialog(true);
        });
        confirmCancel.addEventListener('click', function () {
            closeDialog(false);
        });
        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) {
                closeDialog(false);
            }
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !dialog.hidden) {
                closeDialog(false);
            }
        });
    }

    function copyHref(button) {
        var href = button.getAttribute('data-copy-href') || '';
        var absoluteUrl;
        try {
            absoluteUrl = new URL(href, window.location.href).href;
        } catch (error) {
            absoluteUrl = href;
        }

        function done() {
            var original = button.getAttribute('data-original-label') || button.textContent;
            button.setAttribute('data-original-label', original);
            button.textContent = 'Copied';
            window.setTimeout(function () {
                button.textContent = original;
                button.removeAttribute('data-original-label');
            }, 1600);
        }

        function fallbackCopy() {
            var textarea = document.createElement('textarea');
            textarea.value = absoluteUrl;
            textarea.setAttribute('readonly', '');
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();
            try {
                document.execCommand('copy');
                done();
            } catch (error) {
                button.textContent = absoluteUrl;
            } finally {
                textarea.remove();
            }
        }

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(absoluteUrl).then(done, fallbackCopy);
        } else {
            fallbackCopy();
        }
    }

    document.addEventListener('click', function (event) {
        if (!(event.target instanceof Element)) {
            return;
        }

        var copyButton = event.target.closest('[data-copy-href]');
        if (copyButton) {
            copyHref(copyButton);
            return;
        }

        var target = event.target.closest('a[data-confirm], .print-action');
        if (!target) {
            return;
        }

        if (target.matches('.print-action')) {
            window.print();
            return;
        }

        event.preventDefault();
        var href = target.href;
        var openInNewTab = target.target === '_blank';
        askConfirm(target.dataset.confirm || '', function () {
            if (openInNewTab) {
                window.open(href, '_blank', 'noopener');
            } else {
                window.location.href = href;
            }
        });
    });

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form._lyraConfirmed) {
            return;
        }
        event.preventDefault();
        askConfirm(form.dataset.confirm, function () {
            form._lyraConfirmed = true;
            form.requestSubmit();
        });
    });
}());
