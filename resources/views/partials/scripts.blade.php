@once
<script id="snag-scripts">
(() => {
    'use strict';

    var MESSAGES = {
        success: @json($snag->label('success_message', 'Thank you for your feedback.')),
        error: @json($snag->label('error_message', 'Something went wrong. Please try again.')),
        expired: @json($snag->label('expired_message', 'Your session expired. Please reload the page and try again.'))
    };
    var LABELS = {
        capture: @json($snag->label('screenshot_button_text', 'Select an area of the page')),
        capturing: @json($snag->label('screenshot_busy_text', 'Capturing...'))
    };
    var COLLECT_VIEWPORT = @json($snag->collectsViewport());
    var COLLECT_PAGE_TITLE = @json($snag->collectsPageTitle());
    var MESSAGE_MAX = @json($snag->messageMax());
    var SCREENSHOT_ENABLED = @json($snag->screenshotEnabled());
    var SCREENSHOT_LIBRARY_URL = @json($snag->screenshotEnabled() ? $snag->screenshotLibraryUrl() : null);
    var MAX_ATTACHMENT_BYTES = @json($snag->maxAttachmentBytes());

    /* How long the success state stays on screen before the panel dismisses. */
    var SUCCESS_DISMISS_DELAY = 1600;

    var root = document.querySelector('[data-snag-root]');
    if (!root) {
        return;
    }

    var launcher = root.querySelector('[data-snag-launcher]');
    var modal = root.querySelector('[data-snag-modal]');
    var panel = root.querySelector('[data-snag-panel]');
    var form = root.querySelector('[data-snag-form]');
    var backdrop = root.querySelector('[data-snag-backdrop]');
    var successBox = root.querySelector('[data-snag-success]');
    var errorBox = root.querySelector('[data-snag-form-error]');
    var submitButton = root.querySelector('[data-snag-submit]');
    var counter = root.querySelector('[data-snag-counter]');
    var messageField = root.querySelector('#snag-message');

    if (!launcher || !modal || !panel || !form) {
        return;
    }

    var attachmentInput = form.querySelector('#snag-attachment');
    var captureButtons = root.querySelectorAll('[data-snag-capture-start]');
    var captureLabel = root.querySelector('[data-snag-capture-start-label]');
    var captureResult = root.querySelector('[data-snag-capture-result]');
    var capturePreview = root.querySelector('[data-snag-capture-preview]');
    var captureRemove = root.querySelector('[data-snag-capture-remove]');
    var cropOverlay = root.querySelector('[data-snag-crop]');
    var cropSelection = root.querySelector('[data-snag-crop-selection]');

    var FOCUSABLE = 'a[href],button:not([disabled]),textarea,input:not([type="hidden"]),select,[tabindex]:not([tabindex="-1"])';
    var lastFocused = null;

    /* ---------------------------------------------------------------- open */

    function focusableItems() {
        return Array.prototype.slice.call(panel.querySelectorAll(FOCUSABLE))
            .filter(function (el) { return el.offsetParent !== null || el === document.activeElement; });
    }

    function open() {
        lastFocused = document.activeElement;

        captureContext();

        modal.hidden = false;
        modal.classList.add('snag-is-open');
        root.classList.add('snag-is-open');
        launcher.setAttribute('aria-expanded', 'true');

        var first = focusableItems()[0];
        if (first) {
            first.focus();
        }

        document.addEventListener('keydown', onKeydown, true);
    }

    function close() {
        modal.classList.remove('snag-is-open');
        root.classList.remove('snag-is-open');
        modal.hidden = true;
        launcher.setAttribute('aria-expanded', 'false');

        document.removeEventListener('keydown', onKeydown, true);

        if (lastFocused && typeof lastFocused.focus === 'function') {
            lastFocused.focus();
        } else {
            launcher.focus();
        }
    }

    function isOpen() {
        return modal.classList.contains('snag-is-open');
    }

    function onKeydown(event) {
        if (!isOpen()) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            close();
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        var items = focusableItems();
        if (items.length === 0) {
            return;
        }

        var first = items[0];
        var last = items[items.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        } else if (!panel.contains(document.activeElement)) {
            event.preventDefault();
            first.focus();
        }
    }

    launcher.addEventListener('click', function () {
        if (isOpen()) {
            close();
            return;
        }

        if (form.hidden) {
            resetForm();
        }

        open();
    });

    root.querySelectorAll('[data-snag-close]').forEach(function (button) {
        button.addEventListener('click', close);
    });

    if (backdrop) {
        backdrop.addEventListener('click', close);
    }

    /* ------------------------------------------------------------- context */

    function setValue(selector, value) {
        var field = form.querySelector(selector);
        if (field) {
            field.value = value;
        }
    }

    function captureContext() {
        setValue('[data-snag-page-url]', window.location.href);

        if (COLLECT_PAGE_TITLE) {
            setValue('[data-snag-page-title]', document.title || '');
        }

        if (COLLECT_VIEWPORT) {
            setValue('[data-snag-viewport-width]', String(window.innerWidth || 0));
            setValue('[data-snag-viewport-height]', String(window.innerHeight || 0));
        }
    }

    /* -------------------------------------------------------------- inputs */

    root.querySelectorAll('[data-snag-option]').forEach(function (option) {
        var input = option.querySelector('input[type="radio"]');
        if (!input) {
            return;
        }

        input.addEventListener('change', function () {
            root.querySelectorAll('[data-snag-option]').forEach(function (other) {
                other.classList.remove('snag-option--selected');
            });
            option.classList.add('snag-option--selected');
        });
    });

    function updateCounter() {
        if (counter && messageField) {
            counter.textContent = messageField.value.length + ' / ' + MESSAGE_MAX;
        }
    }

    if (messageField) {
        messageField.addEventListener('input', updateCounter);
        updateCounter();
    }

    /* -------------------------------------------------------------- errors */

    function clearErrors() {
        errorBox.textContent = '';
        errorBox.classList.remove('snag-is-visible');

        form.querySelectorAll('[data-snag-error]').forEach(function (node) {
            node.textContent = '';
            node.classList.remove('snag-is-visible');
        });

        form.querySelectorAll('[aria-invalid]').forEach(function (node) {
            node.removeAttribute('aria-invalid');
        });
    }

    function showFieldErrors(errors) {
        var firstField = null;

        Object.keys(errors || {}).forEach(function (field) {
            var node = form.querySelector('[data-snag-error="' + field + '"]');
            if (!node) {
                return;
            }

            node.textContent = Array.isArray(errors[field]) ? errors[field][0] : String(errors[field]);
            node.classList.add('snag-is-visible');

            var input = form.querySelector('[name="' + field + '"]');
            if (input) {
                input.setAttribute('aria-invalid', 'true');
                if (!firstField) {
                    firstField = input;
                }
            }
        });

        if (firstField && typeof firstField.focus === 'function') {
            firstField.focus();
        }
    }

    function showFormError(message) {
        errorBox.textContent = message;
        errorBox.classList.add('snag-is-visible');
    }

    var successTimer = null;

    function clearSuccessTimer() {
        if (successTimer !== null) {
            window.clearTimeout(successTimer);
            successTimer = null;
        }
    }

    function showSuccess() {
        successBox.textContent = MESSAGES.success;
        successBox.classList.add('snag-is-visible');
        form.hidden = true;

        // Let the confirmation read, then dismiss the panel (side drawer on
        // desktop, bottom sheet on mobile: same element) and clear the form so
        // the next open starts blank.
        clearSuccessTimer();
        successTimer = window.setTimeout(function () {
            successTimer = null;

            if (isOpen()) {
                close();
            }

            resetForm();
        }, SUCCESS_DISMISS_DELAY);
    }

    function resetForm() {
        clearSuccessTimer();
        form.reset();
        form.hidden = false;
        successBox.classList.remove('snag-is-visible');
        clearErrors();
        updateCounter();
        clearCapture();
    }

    /* ------------------------------------------------------ region capture */

    var capturedBlob = null;
    var capturedUrl = null;
    var libraryPromise = null;

    function clearCapture() {
        if (capturedUrl) {
            URL.revokeObjectURL(capturedUrl);
            capturedUrl = null;
        }

        capturedBlob = null;

        if (captureResult) {
            captureResult.hidden = true;
        }

        if (capturePreview) {
            capturePreview.removeAttribute('src');
        }
    }

    function setCapture(blob) {
        clearCapture();

        capturedBlob = blob;
        capturedUrl = URL.createObjectURL(blob);

        if (capturePreview) {
            capturePreview.src = capturedUrl;
        }

        if (captureResult) {
            captureResult.hidden = false;
        }

        // A captured region and a hand-picked file would fight over the same
        // form field, so selecting one clears the other.
        if (attachmentInput) {
            attachmentInput.value = '';
        }
    }

    function setCaptureBusy(busy) {
        captureButtons.forEach(function (button) {
            button.disabled = busy;
        });

        if (captureLabel) {
            captureLabel.textContent = busy ? LABELS.capturing : LABELS.capture;
        }
    }

    function loadLibrary() {
        if (window.html2canvas) {
            return Promise.resolve(window.html2canvas);
        }

        if (libraryPromise) {
            return libraryPromise;
        }

        libraryPromise = new Promise(function (resolve, reject) {
            var script = document.createElement('script');
            script.src = SCREENSHOT_LIBRARY_URL;
            script.async = true;
            script.onload = function () {
                if (window.html2canvas) {
                    resolve(window.html2canvas);
                } else {
                    reject(new Error('html2canvas unavailable'));
                }
            };
            script.onerror = function () {
                libraryPromise = null;
                reject(new Error('html2canvas unreachable'));
            };
            document.head.appendChild(script);
        });

        return libraryPromise;
    }

    /**
     * html2canvas paints transparent where the page never painted, which reads
     * as black once the PNG is flattened. Using the page's own background keeps
     * the capture looking like what the user saw.
     */
    function pageBackground() {
        var candidates = [document.body, document.documentElement];

        for (var i = 0; i < candidates.length; i++) {
            if (!candidates[i]) {
                continue;
            }

            var color = window.getComputedStyle(candidates[i]).backgroundColor;

            if (color && color !== 'transparent' && color.replace(/\s/g, '') !== 'rgba(0,0,0,0)') {
                return color;
            }
        }

        return '#ffffff';
    }

    function toBlob(canvas, type, quality) {
        return new Promise(function (resolve) {
            canvas.toBlob(function (blob) { resolve(blob); }, type, quality);
        });
    }

    function cropTo(source, rect, ratio) {
        var target = document.createElement('canvas');
        target.width = Math.max(1, Math.round(rect.width * ratio));
        target.height = Math.max(1, Math.round(rect.height * ratio));

        var context = target.getContext('2d');
        if (!context) {
            return Promise.resolve(null);
        }

        context.drawImage(
            source,
            Math.round(rect.left * ratio),
            Math.round(rect.top * ratio),
            target.width,
            target.height,
            0,
            0,
            target.width,
            target.height
        );

        return toBlob(target, 'image/png').then(function (blob) {
            // Re-encode rather than let the server reject an oversized PNG.
            if (blob && MAX_ATTACHMENT_BYTES > 0 && blob.size > MAX_ATTACHMENT_BYTES) {
                return toBlob(target, 'image/jpeg', 0.85);
            }

            return blob;
        });
    }

    function captureRegion(rect) {
        setCaptureBusy(true);

        return loadLibrary().then(function (html2canvas) {
            var viewportWidth = document.documentElement.clientWidth;
            var viewportHeight = document.documentElement.clientHeight;

            return html2canvas(document.body, {
                backgroundColor: pageBackground(),
                useCORS: true,
                logging: false,
                scale: Math.min(window.devicePixelRatio || 1, 2),
                x: window.scrollX,
                y: window.scrollY,
                width: viewportWidth,
                height: viewportHeight,
                windowWidth: viewportWidth,
                windowHeight: viewportHeight,
                ignoreElements: function (element) {
                    return !!(element.hasAttribute && element.hasAttribute('data-snag-root'));
                }
            }).then(function (canvas) {
                // Derive the scale from the canvas actually produced instead of
                // trusting the requested one.
                return cropTo(canvas, rect, canvas.width / viewportWidth);
            });
        }).then(function (blob) {
            if (blob) {
                setCapture(blob);
            }
        }).catch(function () {
            // Staying silent is deliberate: the manual upload field is right
            // there, and an error banner would only add noise.
        }).then(function () {
            setCaptureBusy(false);
        });
    }

    /* ------------------------------------------------------- region picker */

    var dragging = false;
    var originX = 0;
    var originY = 0;
    var currentRect = null;

    function rectBetween(x1, y1, x2, y2) {
        var maxWidth = document.documentElement.clientWidth;
        var maxHeight = document.documentElement.clientHeight;

        var left = Math.max(0, Math.min(x1, x2));
        var top = Math.max(0, Math.min(y1, y2));
        var right = Math.min(maxWidth, Math.max(x1, x2));
        var bottom = Math.min(maxHeight, Math.max(y1, y2));

        return {
            left: left,
            top: top,
            width: Math.max(0, right - left),
            height: Math.max(0, bottom - top)
        };
    }

    function drawSelection(rect) {
        if (!cropSelection) {
            return;
        }

        cropSelection.hidden = false;
        cropSelection.style.left = rect.left + 'px';
        cropSelection.style.top = rect.top + 'px';
        cropSelection.style.width = rect.width + 'px';
        cropSelection.style.height = rect.height + 'px';
    }

    function openPicker() {
        if (!cropOverlay) {
            return;
        }

        // The panel has to get out of the way: the user is selecting a region
        // of the page underneath it.
        modal.classList.remove('snag-is-open');
        modal.hidden = true;
        root.classList.remove('snag-is-open');
        root.classList.add('snag-is-capturing');
        document.removeEventListener('keydown', onKeydown, true);

        dragging = false;
        currentRect = null;
        cropOverlay.hidden = false;
        cropOverlay.classList.remove('snag-crop--active');

        if (cropSelection) {
            cropSelection.hidden = true;
        }

        document.addEventListener('keydown', onPickerKeydown, true);
    }

    function closePicker() {
        if (!cropOverlay) {
            return;
        }

        dragging = false;
        cropOverlay.hidden = true;
        cropOverlay.classList.remove('snag-crop--active');
        root.classList.remove('snag-is-capturing');

        if (cropSelection) {
            cropSelection.hidden = true;
        }

        document.removeEventListener('keydown', onPickerKeydown, true);

        open();
    }

    function onPickerKeydown(event) {
        if (event.key === 'Escape') {
            event.preventDefault();
            event.stopPropagation();
            closePicker();
        }
    }

    if (SCREENSHOT_ENABLED && cropOverlay) {
        captureButtons.forEach(function (button) {
            button.addEventListener('click', openPicker);
        });

        cropOverlay.addEventListener('pointerdown', function (event) {
            event.preventDefault();

            dragging = true;
            originX = event.clientX;
            originY = event.clientY;
            currentRect = rectBetween(originX, originY, originX, originY);

            cropOverlay.classList.add('snag-crop--active');
            drawSelection(currentRect);

            if (cropOverlay.setPointerCapture) {
                cropOverlay.setPointerCapture(event.pointerId);
            }
        });

        cropOverlay.addEventListener('pointermove', function (event) {
            if (!dragging) {
                return;
            }

            currentRect = rectBetween(originX, originY, event.clientX, event.clientY);
            drawSelection(currentRect);
        });

        cropOverlay.addEventListener('pointerup', function (event) {
            if (!dragging) {
                return;
            }

            dragging = false;
            currentRect = rectBetween(originX, originY, event.clientX, event.clientY);

            var rect = currentRect;

            // A stray click is not a selection.
            if (rect.width < 12 || rect.height < 12) {
                closePicker();
                return;
            }

            cropOverlay.hidden = true;
            cropOverlay.classList.remove('snag-crop--active');

            if (cropSelection) {
                cropSelection.hidden = true;
            }

            document.removeEventListener('keydown', onPickerKeydown, true);

            // The overlay must be gone from the DOM paint before html2canvas
            // reads the page, or its dimming ends up in the capture.
            window.requestAnimationFrame(function () {
                window.requestAnimationFrame(function () {
                    root.classList.remove('snag-is-capturing');
                    open();
                    captureRegion(rect);
                });
            });
        });

        cropOverlay.addEventListener('pointercancel', function () {
            if (dragging) {
                closePicker();
            }
        });
    }

    if (captureRemove) {
        captureRemove.addEventListener('click', clearCapture);
    }

    if (attachmentInput) {
        attachmentInput.addEventListener('change', function () {
            if (attachmentInput.files && attachmentInput.files.length > 0) {
                clearCapture();
            }
        });
    }

    /* -------------------------------------------------------------- submit */

    form.addEventListener('submit', function (event) {
        // Without fetch the browser performs a normal POST and Laravel
        // redirects back with the flashed message: progressive enhancement.
        if (typeof window.fetch !== 'function' || typeof window.FormData !== 'function') {
            return;
        }

        event.preventDefault();
        clearErrors();
        captureContext();

        submitButton.disabled = true;

        var payload = new FormData(form);

        if (capturedBlob) {
            payload.set(
                'attachment',
                capturedBlob,
                capturedBlob.type === 'image/jpeg' ? 'screenshot.jpg' : 'screenshot.png'
            );
        }

        window.fetch(form.action, {
            method: 'POST',
            body: payload,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        }).then(function (response) {
            if (response.status === 419) {
                showFormError(MESSAGES.expired);
                return null;
            }

            if (response.status === 422) {
                return response.json().then(function (payload) {
                    showFieldErrors(payload.errors);
                    return null;
                });
            }

            if (!response.ok) {
                showFormError(MESSAGES.error);
                return null;
            }

            return response.json().then(function () {
                showSuccess();
            });
        }).catch(function () {
            showFormError(MESSAGES.error);
        }).then(function () {
            submitButton.disabled = false;
        });
    });
})();
</script>
@endonce
