<x-layout title="Sharing a password">
    <h1 class="text-2xl font-semibold text-neutral-900">Share a password</h1>

    <form id="secret-form" action="{{ route('secrets.store') }}" method="POST" class="mt-6 flex flex-col gap-4">
        @csrf

        <div class="flex flex-col gap-2">
            <x-label for="password">Password</x-label>
            <x-input type="password" id="password" required autocomplete="off" />
        </div>

        <div class="flex flex-col gap-2">
            <x-label for="expires_at">Expires on</x-label>
            <x-input type="date" id="expires_at" name="expires_at" required
                     value="{{ now()->addDays(7)->toDateString() }}"
                     min="{{ now()->addDay()->toDateString() }}"
                     max="{{ now()->addDays(30)->toDateString() }}" />
        </div>

        <div class="flex flex-col gap-2">
            <x-label for="max_uses">Maximum views</x-label>
            <x-input type="number" id="max_uses" name="max_uses" value="1" min="1" />
        </div>

        <x-button type="submit">Create link</x-button>
    </form>

    {{-- Shown by create-secret.js once the link is created --}}
    <div id="result" hidden class="mt-6 flex flex-col gap-4">
        <div class="flex flex-col gap-2">
            <x-label for="link">Your link</x-label>
            <x-input type="text" id="link" readonly />
        </div>

        <x-button id="copy-button">Copy link</x-button>
        <x-button id="new-secret-button">Share another password</x-button>
    </div>
</x-layout>
