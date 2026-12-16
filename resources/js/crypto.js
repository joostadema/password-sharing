export async function encrypt(plaintext) {
    const iv = window.crypto.getRandomValues(new Uint8Array(12));
    const key = await window.crypto.subtle.generateKey({name: 'AES-GCM', length: 256}, true, ['encrypt', 'decrypt']);

    const data = new TextEncoder().encode(plaintext); // convert plaintext into bytes

    const encrypted = await window.crypto.subtle.encrypt({name: 'AES-GCM', iv}, key, data);
    const rawKey = await window.crypto.subtle.exportKey('raw', key);

    return {
        ciphertext: toBase64Url(encrypted),
        iv: toBase64Url(iv),
        key: toBase64Url(rawKey),
    };
}

// Turns an ArrayBuffer or Uint8Array into URL-safe text
function toBase64Url(bytes) {
    return new Uint8Array(bytes).toBase64({alphabet: 'base64url', omitPadding: true});
}

export async function decrypt(ciphertext, iv, key) {
    const decrypted = await window.crypto.subtle.decrypt({name: 'AES-GCM', iv: iv}, key, ciphertext);

    return new TextDecoder().decode(decrypted);
}
