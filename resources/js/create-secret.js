import {encrypt} from './crypto';

const form = document.querySelector('#secret-form');
const result = document.querySelector('#result');
const linkInput = document.querySelector('#link');
const copyButton = document.querySelector('#copy-button');
const newSecretButton = document.querySelector('#new-secret-button');
const unlimitedCheckbox = document.querySelector('#unlimited_uses');
const maxUsesInput = document.querySelector('#max_uses');
const stepButtons = document.querySelectorAll('[data-step]');

unlimitedCheckbox?.addEventListener('change', () => {
    maxUsesInput.disabled = unlimitedCheckbox.checked;
    stepButtons.forEach((button) => button.disabled = unlimitedCheckbox.checked);
});

stepButtons.forEach((button) => {
    button.addEventListener('click', () => {
        if (button.dataset.step === 'up') {
            maxUsesInput.stepUp();
        } else {
            maxUsesInput.stepDown();
        }
    });
});

form?.addEventListener('submit', async (event) => {
    event.preventDefault();

    const password = form.elements.password.value;
    const expiresAt = form.elements.expires_at.value;
    const maxUses = unlimitedCheckbox.checked ? null : Number(form.elements.max_uses.value);

    const encrypted = await encrypt(password);

    let response;

    try {
        response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                ciphertext: encrypted.ciphertext,
                iv: encrypted.iv,
                expires_at: expiresAt,
                max_uses: maxUses,
            }),
        });
    } catch (error) {
        console.error(error);
        return;
    }

    //todo proper error handling for user
    if (!response.ok) {
        const body = await response.json().catch(() => null);
        console.error(response.status, body);
        return;
    }

    const {url} = await response.json();
    const link = `${url}#${encrypted.key}`;

    showResult(link);
});

function showResult(link) {
    linkInput.value = link;
    form.elements.password.value = '';

    form.hidden = true;
    result.hidden = false;
}

copyButton?.addEventListener('click', async () => {
    try {
        await navigator.clipboard.writeText(linkInput.value);
        copyButton.textContent = 'Copied!';
    } catch {
        linkInput.select();
        copyButton.textContent = 'Press Ctrl+C to copy';
    }
});

newSecretButton?.addEventListener('click', () => {
    linkInput.value = '';
    copyButton.textContent = 'Copy link';

    result.hidden = true;
    form.hidden = false;
});
