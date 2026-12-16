<textarea {{ $attributes->merge([
    'rows' => 3,
    'autocomplete' => 'off',
    'autocapitalize' => 'off',
    'autocorrect' => 'off',
    'spellcheck' => 'false',
    'class' => 'resize-y rounded-md border border-light-grey bg-white px-3 py-2 font-mono text-neutral-900 focus:border-sky-blue focus:outline-none focus:ring-3 focus:ring-sky-blue/30 disabled:cursor-not-allowed disabled:opacity-50',
]) }}>{{ $slot }}</textarea>
