
document.addEventListener('DOMContentLoaded', function () {

    const notice = document.querySelector(
        '.thauritna-story-submission-status'
    );

    // Stop if there is no notification on this page.
    if (!notice) {
        return;
    }

    const closeButton = notice.querySelector(
        '.thauritna-notice-close'
    );

    let timeoutId;

    function hideNotice() {

        // Prevent hiding the notification more than once.
        if (notice.classList.contains('is-hidden')) {
            return;
        }

        notice.classList.add('is-hidden');

        notice.setAttribute('aria-hidden', 'true');

        if (closeButton) {
            closeButton.disabled = true;
        }

        window.clearTimeout(timeoutId);
    }

    // Close when the user clicks the close button.
    if (closeButton) {
        closeButton.addEventListener('click', hideNotice);
    }

    // Automatically close after 5 seconds.
    timeoutId = window.setTimeout(hideNotice, 5000);

});
