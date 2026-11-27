<x-layout.app :pageTitle="$pageTitle">
    <div class="space-y-6" x-data="settingsPage()">
        <header>
            <h1 class="text-2xl font-bold text-heading" x-text="$t('settings.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('settings.subtitle')"></p>
        </header>

        <div class="surface-card rounded-2xl border p-5">
            {{-- tabs --}}
            <div class="flex flex-wrap gap-2 border-b border-themed">
                <button type="button" @click="tab = 'profile'" class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition" :class="tab === 'profile' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-body'">
                    <x-icon name="user" :size="16" /> <span x-text="$t('settings.tabProfile')"></span>
                </button>
                <button type="button" @click="tab = 'platform'" class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition" :class="tab === 'platform' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-body'">
                    <x-icon name="settings" :size="16" /> <span x-text="$t('settings.tabPlatform')"></span>
                </button>
                <button type="button" @click="tab = 'notifications'" class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition" :class="tab === 'notifications' ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-body'">
                    <x-icon name="bell" :size="16" /> <span x-text="$t('settings.tabNotifications')"></span>
                </button>
            </div>

            <div class="mt-6">
                {{-- Profile --}}
                <div x-show="tab === 'profile'" class="max-w-lg space-y-5">
                    <div class="flex items-center gap-4">
                        <span class="flex h-16 w-16 items-center justify-center overflow-hidden rounded-full bg-brand-500 text-lg font-bold text-white">
                            <template x-if="$store.auth.user?.avatar"><img :src="$store.auth.user.avatar" :alt="$store.auth.user?.name || ''" class="h-full w-full object-cover" /></template>
                            <template x-if="!$store.auth.user?.avatar"><span x-text="($store.auth.user?.name || 'A').charAt(0).toUpperCase()"></span></template>
                        </span>
                        <div>
                            <p class="font-medium text-heading" x-text="$store.auth.user?.name"></p>
                            <p class="text-sm text-muted" x-text="$store.auth.user?.role"></p>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('settings.name')"></label>
                        <input x-model="name" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('settings.email')"></label>
                        <input x-model="email" type="email" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <button type="button" @click="$store.auth.updateProfile({ name, email }); $store.ui.notifySuccess($t('settings.saved'))" class="h-11 rounded-lg bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>

                {{-- Platform --}}
                <div x-show="tab === 'platform'" class="max-w-lg space-y-5">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('settings.platformName')"></label>
                        <input x-model="platformName" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('settings.supportEmail')"></label>
                        <input x-model="supportEmail" type="email" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('settings.language')"></label>
                        <select :value="$store.ui.lang" @change="$store.ui.setLang($event.target.value)" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                            <template x-for="l in $store.ui.languages" :key="l.code">
                                <option :value="l.code" x-text="l.label"></option>
                            </template>
                        </select>
                    </div>
                    <x-ui.toggle-row titleKey="settings.darkMode" descKey="settings.darkModeDesc" checkedExpr="$store.ui.darkMode" toggleExpr="$store.ui.toggleDarkMode()" />
                    <x-ui.toggle-row titleKey="settings.autoplay" descKey="settings.autoplayDesc" checkedExpr="autoplay" toggleExpr="autoplay = !autoplay" />
                    <x-ui.toggle-row titleKey="settings.maturityFilter" descKey="settings.maturityFilterDesc" checkedExpr="maturityFilter" toggleExpr="maturityFilter = !maturityFilter" />
                    <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))" class="h-11 rounded-lg bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>

                {{-- Notifications --}}
                <div x-show="tab === 'notifications'" class="max-w-lg space-y-5">
                    <x-ui.toggle-row titleKey="settings.notifyNewTitles" descKey="settings.notifyNewTitlesDesc" checkedExpr="notifs.newTitles" toggleExpr="notifs.newTitles = !notifs.newTitles" />
                    <x-ui.toggle-row titleKey="settings.notifyBilling" descKey="settings.notifyBillingDesc" checkedExpr="notifs.billing" toggleExpr="notifs.billing = !notifs.billing" />
                    <x-ui.toggle-row titleKey="settings.notifyDigest" descKey="settings.notifyDigestDesc" checkedExpr="notifs.digest" toggleExpr="notifs.digest = !notifs.digest" />
                    <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))" class="h-11 rounded-lg bg-brand-500 px-6 text-sm font-semibold text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function settingsPage() {
            return {
                tab: 'profile',
                name: ($store.auth.user && $store.auth.user.name) || '',
                email: ($store.auth.user && $store.auth.user.email) || '',
                autoplay: true,
                maturityFilter: false,
                platformName: 'Streamly',
                supportEmail: 'suporte@streamly.com',
                notifs: { newTitles: true, billing: true, digest: false },
            };
        }
    </script>
    @endpush
</x-layout.app>
