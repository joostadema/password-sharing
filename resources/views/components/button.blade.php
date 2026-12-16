<button {{ $attributes->merge([
    'type' => 'button',
    'class' => 'cursor-pointer rounded-md bg-sky-blue px-4 py-2 font-medium text-neutral-900 hover:brightness-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-davys-grey disabled:cursor-not-allowed disabled:opacity-50',
]) }}>
    {{ $slot }}
</button>
