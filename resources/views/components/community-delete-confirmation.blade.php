<dialog class="order-delete-dialog" aria-labelledby="community-delete-title" aria-describedby="community-delete-message" data-community-delete-dialog>
    <div class="order-delete-dialog-content">
        <span class="order-delete-dialog-icon material-symbols-outlined" aria-hidden="true">delete</span>
        <h2 id="community-delete-title">{{ __('ui.delete_own') }}</h2>
        <p id="community-delete-message" data-community-delete-message></p>
        <div class="order-delete-dialog-actions">
            <button type="button" class="order-delete-cancel" data-community-delete-cancel autofocus>{{ __('ui.cancel') }}</button>
            <button type="button" class="order-delete-accept" data-community-delete-accept>{{ __('ui.delete_own') }}</button>
        </div>
    </div>
</dialog>
@push('scripts')
<script>
(() => {
    const dialog = document.querySelector('[data-community-delete-dialog]');
    if (!dialog) return;
    const message = dialog.querySelector('[data-community-delete-message]');
    let pendingForm = null;
    dialog.addEventListener('close', () => { pendingForm = null; });

    // Event delegation: also works for comments added later without a page reload.
    document.addEventListener('submit', event => {
        const form = event.target.closest('form.review-delete-form');
        if (!form) return;
        if (form.dataset.confirmed === 'true') {
            delete form.dataset.confirmed;
            return;
        }
        event.preventDefault();
        pendingForm = form;
        message.textContent = form.dataset.confirmMessage || '';
        dialog.showModal();
    });

    dialog.querySelector('[data-community-delete-cancel]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
    dialog.querySelector('[data-community-delete-accept]').addEventListener('click', () => {
        const form = pendingForm;
        dialog.close();
        if (!form) return;
        removeWithoutReload(form);
    });

    // Delete in the background and remove the element from the page (no reload).
    async function removeWithoutReload(form) {
        const target = form.closest('.review-comment-row') || form.closest('article.review-tile');
        const countLabel = form.closest('details')?.querySelector('[data-comment-count]');
        const button = form.querySelector('button[type="submit"]');
        if (button) button.disabled = true;
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                credentials: 'same-origin',
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (!response.ok) throw new Error('delete failed');
            const payload = await response.json().catch(() => ({}));
            if (countLabel && payload.comments_count_label) countLabel.textContent = payload.comments_count_label;
            if (target) {
                target.style.transition = 'opacity .2s ease';
                target.style.opacity = '0';
                setTimeout(() => target.remove(), 200);
            }
        } catch (error) {
            // Fallback: normal form submit (page reloads) if the background request failed.
            if (button) button.disabled = false;
            form.dataset.confirmed = 'true';
            form.requestSubmit();
        }
    }
})();
</script>
@endpush