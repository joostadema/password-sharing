<x-layout title="Shared password">
    <h1 class="text-2xl">A password has been shared with you</h1>

    <button type="button" id="reveal-button"
            data-reveal-url="{{ route('secrets.reveal', $secret) }}"
            class="mt-6 border">
        Reveal password
    </button>

    {{-- Filled in by reveal-secret.js when something goes wrong --}}
    <p id="reveal-error" hidden class="mt-6 text-red-600"></p>

    {{-- Shown by reveal-secret.js once the password is decrypted --}}
    <div id="reveal-result" hidden class="mt-6 flex flex-col gap-4">
        <div class="flex flex-col">
            <label for="revealed-password">Password</label>
            <input type="text" id="revealed-password" readonly class="border">
        </div>

        <button type="button" id="copy-password-button" class="border">Copy password</button>
    </div>
</x-layout>
