import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

const showNavigationProgress = (event) => {
    const link = event.target.closest('a');

    if (! link || link.target === '_blank' || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
    }

    const destination = new URL(link.href, window.location.href);

    if (destination.origin === window.location.origin && destination.href !== window.location.href) {
        document.body.classList.add('is-navigating');
    }
};

const showSubmissionProgress = (event) => {
    const form = event.target;

    if (! form.matches('form') || form.dataset.submitting === 'true') {
        return;
    }

    form.dataset.submitting = 'true';
    document.body.classList.add('is-navigating');

    const button = form.querySelector('button[type="submit"], button:not([type])');

    if (! button) {
        return;
    }

    button.disabled = true;
    button.setAttribute('aria-busy', 'true');
    button.insertAdjacentHTML('afterbegin', '<span class="loading-spinner" aria-hidden="true"></span>');
};

document.addEventListener('click', showNavigationProgress);
document.addEventListener('submit', showSubmissionProgress);
window.addEventListener('pageshow', () => document.body.classList.remove('is-navigating'));
