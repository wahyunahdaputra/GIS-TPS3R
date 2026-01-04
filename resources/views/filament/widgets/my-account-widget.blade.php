<x-filament-widgets::widget class="fi-account-widget">
    <x-filament::card>
        <div class="flex items-center justify-between">

            <div class="flex items-center gap-x-3">
                <x-filament-panels::avatar.user size="lg" :user="auth()->user()" />
                <div class="flex-1">
                    <h2 class="text-base font-semibold leading-6 text-gray-950 dark:text-white">
                        Selamat Datang
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ auth()->user()->name }}
                    </p>
                </div>
            </div>

            <form
                action="{{ filament()->getLogoutUrl() }}"
                method="post"
            >
                @csrf
                <x-filament::button
                    color="gray"
                    icon="heroicon-m-arrow-left-on-rectangle"
                    icon-alias="panels::widgets.account.logout-button"
                    labeled-from="sm"
                    type="submit"
                >
                    {{ __('filament-panels::widgets/account-widget.actions.logout.label') }}
                </x-filament::button>
            </form>

        </div>
    </x-filament::card>
</x-filament-widgets::widget>