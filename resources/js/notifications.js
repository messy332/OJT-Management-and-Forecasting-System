const containerId = 'ngipa-notification-container';

function ensureContainer() {
    let container = document.getElementById(containerId);

    if (!container) {
        container = document.createElement('div');
        container.id = containerId;
        container.setAttribute('aria-live', 'polite');
        container.setAttribute('aria-atomic', 'false');
        document.body.appendChild(container);
    }

    return container;
}

function iconMarkup(type) {
    const icons = {
        success: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>',
        error: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        warning: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>',
        validation: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M4.93 4.93l14.14 14.14M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        info: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    };

    return `<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor">${icons[type] || icons.info}</svg>`;
}

function notify(type, title, message, duration = 4500) {
    const container = ensureContainer();
    const notification = document.createElement('div');
    const safeType = ['success', 'error', 'warning', 'validation', 'info'].includes(type) ? type : 'info';
    const safeTitle = String(title || ({ success: 'Success', error: 'Something Went Wrong', warning: 'Warning', validation: 'Invalid Input', info: 'Information' }[safeType]));
    const safeMessage = String(message || 'Please try again.');

    notification.className = `ngipa-notification ngipa-notification-${safeType}`;
    notification.setAttribute('role', safeType === 'error' ? 'alert' : 'status');
    notification.innerHTML = `
        <div class="ngipa-notification-icon">${iconMarkup(safeType)}</div>
        <div class="ngipa-notification-content">
            <strong>${safeTitle.replace(/[<>&"]/g, char => ({'<':'&lt;','>':'&gt;','&':'&amp;','"':'&quot;'}[char]))}</strong>
            <span>${safeMessage.replace(/[<>&"]/g, char => ({'<':'&lt;','>':'&gt;','&':'&amp;','"':'&quot;'}[char]))}</span>
        </div>
        <button type="button" class="ngipa-notification-close" aria-label="Dismiss notification">&times;</button>
    `;

    container.appendChild(notification);
    requestAnimationFrame(() => notification.classList.add('ngipa-notification-visible'));

    let timeoutId;
    const dismiss = () => {
        clearTimeout(timeoutId);
        notification.classList.remove('ngipa-notification-visible');
        notification.classList.add('ngipa-notification-leaving');
        window.setTimeout(() => notification.remove(), 220);
    };

    notification.querySelector('.ngipa-notification-close').addEventListener('click', dismiss);
    timeoutId = window.setTimeout(dismiss, duration);
}

window.NGIPANotifications = Object.freeze({
    success: (message, title = 'Success') => notify('success', title, message),
    error: (message, title = 'Something Went Wrong') => notify('error', title, message),
    warning: (message, title = 'Warning') => notify('warning', title, message),
    validation: (message, title = 'Invalid Input') => notify('validation', title, message),
    info: (message, title = 'Information') => notify('info', title, message),
});

window.alert = (message) => {
    const text = String(message || 'Please try again.');
    const lowerText = text.toLowerCase();
    const type = lowerText.includes('error') || lowerText.includes('failed') || lowerText.includes('unable')
        ? 'error'
        : lowerText.includes('warning') || lowerText.includes('required')
            ? 'warning'
            : 'info';

    notify(type, type === 'error' ? 'Something Went Wrong' : type === 'warning' ? 'Warning' : 'Information', text);
};

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-ngipa-notification]').forEach((element) => {
        notify(
            element.dataset.ngipaType || 'info',
            element.dataset.ngipaTitle || null,
            element.dataset.ngipaMessage || ''
        );
    });

    document.addEventListener('invalid', (event) => {
        const input = event.target;
        if (!(input instanceof HTMLInputElement || input instanceof HTMLTextAreaElement || input instanceof HTMLSelectElement)) {
            return;
        }

        if (input.validity.valueMissing) {
            window.NGIPANotifications.validation('Please complete all required fields.', 'Invalid Input');
        } else if (input.validity.typeMismatch) {
            window.NGIPANotifications.validation('Please enter a valid value.', 'Invalid Input');
        }
    }, true);

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || form.dataset.ngipaSubmitting === 'true') {
            event.preventDefault();
            return;
        }

        if (!form.checkValidity()) {
            window.NGIPANotifications.validation('Please check the highlighted fields.');
            return;
        }

        form.dataset.ngipaSubmitting = 'true';
        form.querySelectorAll('button[type="submit"], input[type="submit"]').forEach((button) => {
            button.disabled = true;
        });
    }, true);
});

const originalFetch = window.fetch.bind(window);
window.fetch = async (...args) => {
    let response;

    try {
        response = await originalFetch(...args);
    } catch (error) {
        window.NGIPANotifications.error('Unable to connect to the server. Check your connection and try again.');
        throw error;
    }

    if ([401, 419].includes(response.status)) {
        window.NGIPANotifications.warning('Your session has expired. Please sign in again.');
    } else if (response.status === 403) {
        window.NGIPANotifications.error('You are not authorized to perform this action.');
    } else if (response.status === 422) {
        window.NGIPANotifications.validation('Please check the information you entered.');
    } else if (response.status >= 500) {
        window.NGIPANotifications.error('We encountered a problem processing your request. Please try again later.');
    }

    return response;
};
