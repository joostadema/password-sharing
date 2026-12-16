import {decrypt} from './crypto';

const revealButton = document.querySelector('#reveal-button');
const result = document.querySelector('#reveal-result');
const passwordInput = document.querySelector('#revealed-password');
const copyButton = document.querySelector('#copy-password-button');
const errorMessage = document.querySelector('#reveal-error');

revealButton?.addEventListener('click', async () => {
    let key;

    try {
        const keyBytes = Uint8Array.fromBase64(window.location.hash.slice(1), {alphabet: 'base64url'});

        if (keyBytes.length !== 32) {
            throw new Error('Key has the wrong length');
        }

        key = await window.crypto.subtle.importKey('raw', keyBytes, {name: 'AES-GCM'}, false, ['decrypt']);
    } catch (error) {
        console.error(error);
        showError('This link is incomplete. Ask the sender for the full link.');
        return;
    }

    revealButton.disabled = true; // prevent a double click from using up two views

    let response;

    try {
        response = await fetch(revealButton.dataset.revealUrl, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
        });
    } catch (error) {
        console.error(error);
        showError('Something went wrong. Check your connection and try again.');
        revealButton.disabled = false;
        return;
    }

    if (!response.ok) {
        showError('This link has expired or has already been used.');
        return;
    }

    try {
        const {ciphertext: cipherString, iv: ivString} = await response.json();

        const ciphertext = Uint8Array.fromBase64(cipherString, {alphabet: 'base64url'});
        const iv = Uint8Array.fromBase64(ivString, {alphabet: 'base64url'});

        const plaintext = await decrypt(ciphertext, iv, key);

        showResult(plaintext);
    } catch (error) {
        console.error(error);
        showError('This link is invalid or incomplete. Ask the sender for the full link.');
    }
});

function showResult(password) {
    passwordInput.value = password;

    revealButton.hidden = true;
    result.hidden = false;
}

function showError(message) {
    errorMessage.textContent = message;
    errorMessage.hidden = false;
}

copyButton?.addEventListener('click', async () => {
    try {
        await navigator.clipboard.writeText(passwordInput.value);
        copyButton.textContent = 'Copied!';
    } catch {
        passwordInput.select();
        copyButton.textContent = 'Press Ctrl+C to copy';
    }
});
