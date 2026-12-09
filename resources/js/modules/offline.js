/**
 * PRD R09 / UXS: offline shows a clear banner and blocks every form submission
 * (no offline writes, no background sync, nothing persisted locally).
 */
export function initOffline(doc = document, win = window) {
    const banner = doc.querySelector('[data-offline-banner]');

    const update = () => {
        if (banner) {
            banner.hidden = win.navigator.onLine;
        }
    };

    doc.addEventListener(
        'submit',
        (event) => {
            if (!win.navigator.onLine) {
                event.preventDefault();
                event.stopImmediatePropagation();
            }
        },
        true,
    );

    win.addEventListener('online', update);
    win.addEventListener('offline', update);
    update();
}
