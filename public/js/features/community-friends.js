document.addEventListener('submit', async (event) => {
    const form = event.target.closest('[data-friend-request-form]');
    if (!form) return;

    event.preventDefault();
    const button = form.querySelector('[data-friend-request-submit]');
    const feedback = form.querySelector('.review-friend-feedback');
    if (!button || button.disabled) return;

    const originalContent = [...button.childNodes].map((node) => node.cloneNode(true));
    button.disabled = true;
    button.classList.add('is-loading');
    form.classList.remove('has-error');
    if (feedback) {
        feedback.hidden = true;
        feedback.textContent = '';
    }

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            credentials: 'same-origin',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });
        const result = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(result.message || 'Could not send the friend request. Please try again.');

        const icon = document.createElement('span');
        icon.className = 'material-symbols-outlined';
        icon.setAttribute('aria-hidden', 'true');
        icon.textContent = 'schedule';
        const label = document.createElement('span');
        label.textContent = result.message || 'Friend request sent';
        button.replaceChildren(icon, label);
        button.classList.remove('is-loading');
        button.classList.add('is-sent');
        button.setAttribute('aria-label', label.textContent);
    } catch (error) {
        button.disabled = false;
        button.classList.remove('is-loading');
        button.replaceChildren(...originalContent);
        if (feedback) {
            feedback.hidden = false;
            feedback.textContent = error.message;
        }
        form.classList.add('has-error');
    }
});
