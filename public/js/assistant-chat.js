(() => {
    const root = document.querySelector('[data-reloop-assistant]');
    if (!root) return;

    const panel = root.querySelector('[data-assistant-panel]');
    const launcher = root.querySelector('[data-assistant-open]');
    const closeButton = root.querySelector('[data-assistant-close]');
    const resetButton = root.querySelector('[data-assistant-reset]');
    const thread = root.querySelector('[data-assistant-thread]');
    const form = root.querySelector('[data-assistant-form]');
    const input = root.querySelector('[data-assistant-input]');
    const sendButton = root.querySelector('[data-assistant-send]');
    const copyNode = root.querySelector('[data-assistant-copy]');
    let copy;
    try {
        copy = JSON.parse(copyNode?.textContent || '{}');
    } catch {
        return;
    }
    let history = [];
    let pendingNode = null;

    const appendMessage = (text, role, className = '') => {
        const message = document.createElement('div');
        message.className = `reloop-assistant-message ${role}${className ? ` ${className}` : ''}`;
        message.textContent = text;
        thread.append(message);
        thread.scrollTop = thread.scrollHeight;
        return message;
    };

    const resetConversation = () => {
        history = [];
        pendingNode = null;
        thread.replaceChildren();
        appendMessage(copy.welcome, 'assistant');
        input.value = '';
        input.style.height = '';
        input.focus();
    };

    const openPanel = () => {
        panel.hidden = false;
        launcher.setAttribute('aria-expanded', 'true');
        window.requestAnimationFrame(() => {
            if (window.matchMedia('(min-width: 521px)').matches) input.focus({ preventScroll: true });
            else panel.focus({ preventScroll: true });
        });
    };

    const closePanel = () => {
        panel.hidden = true;
        launcher.setAttribute('aria-expanded', 'false');
        launcher.focus({ preventScroll: true });
    };

    launcher.addEventListener('click', () => panel.hidden ? openPanel() : closePanel());
    closeButton.addEventListener('click', closePanel);
    resetButton.addEventListener('click', resetConversation);

    root.querySelectorAll('[data-assistant-suggestion]').forEach((button) => {
        button.addEventListener('click', () => {
            input.value = button.dataset.assistantSuggestion || '';
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.focus();
        });
    });

    input.addEventListener('input', () => {
        input.style.height = 'auto';
        input.style.height = `${Math.min(input.scrollHeight, 112)}px`;
    });

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !panel.hidden) closePanel();
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const text = input.value.trim();
        if (!text || sendButton.disabled) return;

        appendMessage(text, 'user');
        input.value = '';
        input.style.height = '';
        sendButton.disabled = true;
        resetButton.disabled = true;
        pendingNode = document.createElement('div');
        pendingNode.className = 'reloop-assistant-message assistant pending';
        pendingNode.setAttribute('role', 'status');
        pendingNode.textContent = copy.busy;
        const dots = document.createElement('span');
        dots.className = 'reloop-assistant-typing';
        dots.setAttribute('aria-hidden', 'true');
        dots.innerHTML = '<i></i><i></i><i></i>';
        pendingNode.append(dots);
        thread.append(pendingNode);
        thread.scrollTop = thread.scrollHeight;

        const nextHistory = [...history, { role: 'user', text }].slice(-12);
        try {
            const response = await fetch(root.dataset.endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                body: JSON.stringify({ messages: nextHistory }),
            });
            const result = await response.json();
            pendingNode?.remove();
            pendingNode = null;

            if (!response.ok || typeof result.reply !== 'string') {
                appendMessage(result.message || copy.error, 'assistant');
                return;
            }

            history = [...history, { role: 'user', text }, { role: 'model', text: result.reply }].slice(-10);
            appendMessage(result.reply, 'assistant');
        } catch {
            pendingNode?.remove();
            pendingNode = null;
            appendMessage(copy.error, 'assistant');
        } finally {
            sendButton.disabled = false;
            resetButton.disabled = false;
            input.focus({ preventScroll: true });
        }
    });
})();
