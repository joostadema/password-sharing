<x-layout title="Shared password">
    <h1 class="text-2xl font-semibold text-neutral-900">A password has been shared with you</h1>

    <x-button id="reveal-button"
              data-reveal-url="{{ route('secrets.reveal', $secret) }}"
              class="mt-6">
        Reveal password
    </x-button>

    {{-- Filled in by reveal-secret.js when something goes wrong --}}
    <p id="reveal-error" hidden class="mt-6 text-red-700"></p>

    {{-- Shown by reveal-secret.js once the password is decrypted --}}
    <div id="reveal-result" hidden class="mt-6 flex flex-col gap-4">
        <div class="flex flex-col gap-2">
            <x-label for="revealed-password">Password</x-label>
            <x-input type="text" id="revealed-password" readonly />
        </div>

        <x-button id="copy-password-button">Copy password</x-button>
    </div>
</x-layout>
