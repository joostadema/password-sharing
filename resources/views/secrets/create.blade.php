<x-layout title="Sharing a password">
    <h1 class="text-2xl font-semibold text-neutral-900">Share a password</h1>

    <form id="secret-form" action="{{ route('secrets.store') }}" method="POST" class="mt-6 flex flex-col gap-4">
        @csrf

        <div class="flex flex-col gap-2">
            <x-label for="password">Password</x-label>
            <x-textarea id="password" required />
        </div>

        <div class="flex flex-col gap-2">
            <x-label for="expires_at">Expires on</x-label>
            <x-input type="date" id="expires_at" name="expires_at" required
                     value="{{ now('Europe/Amsterdam')->addDays(7)->toDateString() }}"
                     min="{{ now('Europe/Amsterdam')->addDay()->toDateString() }}"
                     max="{{ now('Europe/Amsterdam')->addDays(30)->toDateString() }}" />
        </div>

        <div class="flex flex-col gap-2">
            <x-label for="max_uses">Maximum views</x-label>

            <div class="flex items-center gap-4">
                <div class="relative min-w-0 flex-1">
                    <x-input type="number" id="max_uses" name="max_uses" value="1" min="1" max="100" required
                             class="w-full pr-20 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none" />

                    <div class="absolute inset-y-px right-px flex">
                        <button type="button" data-step="down" aria-label="Fewer views"
                                class="flex w-9 cursor-pointer items-center justify-center border-l border-light-grey text-lg leading-none text-neutral-900 hover:text-sky-blue disabled:cursor-not-allowed disabled:opacity-50">
                            &minus;
                        </button>
                        <button type="button" data-step="up" aria-label="More views"
                                class="flex w-9 cursor-pointer items-center justify-center border-l border-light-grey text-lg leading-none text-neutral-900 hover:text-sky-blue disabled:cursor-not-allowed disabled:opacity-50">
                            +
                        </button>
                    </div>
                </div>

                <label for="unlimited_uses" class="flex cursor-pointer items-center gap-2 select-none">
                    <span class="relative flex">
                        <input type="checkbox" id="unlimited_uses"
                               class="peer size-5 cursor-pointer appearance-none rounded bg-light-grey checked:bg-sky-blue focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-blue">

                        <svg class="pointer-events-none absolute inset-0 hidden size-5 text-neutral-900 peer-checked:block"
                             viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.5"
                             stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 10.5l3 3 7-7"/>
                        </svg>
                    </span>

                    Unlimited
                </label>
            </div>
        </div>

        <p id="form-error" hidden class="text-red-700"></p>

        <x-button type="submit" id="submit-button">Create link</x-button>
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
