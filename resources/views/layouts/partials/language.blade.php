<form method="POST" action="{{ route('display-language') }}" class="flex flex-wrap items-center gap-1 text-xs">
    @csrf
    <input type="hidden" name="destination" value="{{ $destination }}">
    <span class="sr-only">{{ __('presentation.language') }}</span>
    @foreach (['fa' => 'فارسی', 'en' => 'English', 'default' => __('presentation.language_default')] as $code => $label)
        <button type="submit" name="locale" value="{{ $code }}" @class([
            'rounded-md px-2 py-1 font-medium focus-visible:outline focus-visible:outline-2 focus-visible:outline-amber-500',
            'bg-amber-100 text-amber-900 dark:bg-amber-900 dark:text-amber-100' => session('display_locale', 'default') === $code,
        ]) aria-pressed="{{ session('display_locale', 'default') === $code ? 'true' : 'false' }}">{{ $label }}</button>
    @endforeach
</form>
