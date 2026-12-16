<x-layout title="Sharing a password">
    <h1 class="text-2xl">Share a password</h1>

    <form id="secret-form" action="{{ route('secrets.store') }}" method="POST" class="mt-6 flex flex-col gap-4">
        @csrf

        <div class="flex flex-col">
            <label for="password">Password</label>
            <input type="password" id="password" required autocomplete="off" class="border">
        </div>

        <div class="flex flex-col">
            <label for="expires_at">Expires on</label>
            <input type="date" id="expires_at" name="expires_at" required
                   value="{{ now()->addDays(7)->toDateString() }}"
                   min="{{ now()->addDay()->toDateString() }}"
                   max="{{ now()->addDays(30)->toDateString() }}"
                   class="border">
        </div>

        <div class="flex flex-col">
            <label for="max_uses">Maximum views</label>
            <input type="number" id="max_uses" name="max_uses" value="1" min="1" class="border">
        </div>

        <button type="submit" class="border">Create link</button>
    </form>

    {{-- Shown by create-secret.js once the link is created --}}
    <div id="result" hidden class="mt-6 flex flex-col gap-4">
        <div class="flex flex-col">
            <label for="link">Your link</label>
            <input type="text" id="link" readonly class="border">
        </div>

        <button type="button" id="copy-button" class="border">Copy link</button>
        <button type="button" id="new-secret-button" class="border">Share another password</button>
    </div>
</x-layout>
