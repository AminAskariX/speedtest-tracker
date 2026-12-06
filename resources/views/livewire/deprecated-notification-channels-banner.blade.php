<div>
    @if ($this->hasDeprecatedChannels)
        <div class="rounded-md bg-amber-50 dark:bg-amber-500/10 p-4 outline outline-amber-500/20">
            <div class="flex">
                <div class="shrink-0">
                    <x-tabler-alert-triangle class="size-5 text-amber-400" />
                </div>

                <div class="ms-3 flex-1">
                    <h3 class="text-sm font-medium text-amber-800 dark:text-amber-300">
                        {{ __('presentation.deprecated_channels') }}
                    </h3>
                    <div class="mt-2 text-sm text-amber-700 dark:text-amber-400">
                        <p>
                            {{ __('presentation.deprecated_intro') }} <strong>{{ implode(', ', $this->deprecatedChannelsList) }}</strong>.
                        </p>
                        <p class="mt-1">
                            {{ __('presentation.deprecated_notice') }} <a href="{{ url('/admin/notification') }}" class="font-medium underline hover:text-amber-900 dark:hover:text-amber-200">{{ __('presentation.migrate_apprise') }}</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
